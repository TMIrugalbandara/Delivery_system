<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * ApiController
 * REST API endpoints for mobile applications.
 * All responses are JSON.
 */
class ApiController extends CI_Controller
{
    protected $current_user = NULL;

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('User_model','Package_model','Branch_model','Tracking_model','Handover_model'));
        $this->load->helper(array('url','sms'));
        $this->output->set_content_type('application/json');
    }

    // ── Auth helper ───────────────────────────────────────────
    private function _authenticate($roles = array())
    {
        $token = $this->input->get_request_header('Authorization', TRUE);
        if ($token && strpos($token, 'Bearer ') === 0) {
            $token = substr($token, 7);
        }
        // Simple token: base64(user_id:email:role) for demo
        // In production, use JWT or a tokens table
        if ( ! $token) {
            $this->_json(array('success' => FALSE, 'message' => 'Unauthorized'), 401);
            return FALSE;
        }
        $decoded = base64_decode($token);
        $parts   = explode(':', $decoded);
        if (count($parts) < 2) {
            $this->_json(array('success' => FALSE, 'message' => 'Invalid token'), 401);
            return FALSE;
        }
        $user = $this->User_model->get_by_email($parts[1]);
        if ( ! $user || ! $user['is_active']) {
            $this->_json(array('success' => FALSE, 'message' => 'Unauthorized'), 401);
            return FALSE;
        }
        if ( ! empty($roles) && ! in_array($user['role'], $roles)) {
            $this->_json(array('success' => FALSE, 'message' => 'Forbidden'), 403);
            return FALSE;
        }
        $this->current_user = $user;
        return TRUE;
    }

    private function _json($data, $status = 200)
    {
        http_response_code($status);
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── POST /api/v1/auth/login ───────────────────────────────
    public function login()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            $this->_json(array('success' => FALSE, 'message' => 'Method not allowed'), 405);
        }

        $input    = json_decode($this->input->raw_input_stream, TRUE);
        $email    = isset($input['email'])    ? trim($input['email'])    : '';
        $password = isset($input['password']) ? trim($input['password']) : '';

        if ( ! $email || ! $password) {
            $this->_json(array('success' => FALSE, 'message' => 'Email and password required'), 422);
        }

        $user = $this->User_model->get_by_email($email);
        if ( ! $user || ! $this->User_model->verify_password($password, $user['password'])) {
            $this->_json(array('success' => FALSE, 'message' => 'Invalid credentials'), 401);
        }

        // Generate simple token
        $token = base64_encode($user['id'] . ':' . $user['email'] . ':' . $user['role']);

        $this->_json(array(
            'success' => TRUE,
            'token'   => $token,
            'user'    => array(
                'id'        => $user['id'],
                'full_name' => $user['full_name'],
                'email'     => $user['email'],
                'role'      => $user['role'],
                'branch_id' => $user['branch_id'],
            ),
        ));
    }

    // ── GET /api/v1/track/{tracking_number} ───────────────────
    public function track($tracking_number = '')
    {
        $tracking_number = strtoupper(trim($tracking_number));
        if ( ! $tracking_number) {
            $this->_json(array('success' => FALSE, 'message' => 'Tracking number required'), 422);
        }

        $package = $this->Package_model->get_by_tracking($tracking_number);
        if ( ! $package) {
            $this->_json(array('success' => FALSE, 'message' => 'Package not found'), 404);
        }

        $history = $this->Tracking_model->get_package_history($package['id']);

        // Strip sensitive data for public endpoint
        unset($package['sender_phone'], $package['created_by']);

        $this->_json(array(
            'success' => TRUE,
            'package' => $package,
            'history' => $history,
        ));
    }

    // ── GET /api/v1/packages ──────────────────────────────────
    public function packages()
    {
        if ( ! $this->_authenticate(array('admin','branch_staff'))) return;

        $filters = array(
            'status'    => $this->input->get('status',    TRUE),
            'branch_id' => $this->input->get('branch_id', TRUE),
            'search'    => $this->input->get('search',    TRUE),
        );
        $limit  = (int)$this->input->get('limit')  ?: 20;
        $offset = (int)$this->input->get('offset') ?: 0;

        $packages = $this->Package_model->get_all($filters, $limit, $offset);
        $total    = $this->Package_model->count_all($filters);

        $this->_json(array(
            'success'  => TRUE,
            'total'    => $total,
            'limit'    => $limit,
            'offset'   => $offset,
            'packages' => $packages,
        ));
    }

    // ── GET /api/v1/packages/{id} ─────────────────────────────
    public function package($id)
    {
        if ( ! $this->_authenticate()) return;

        $package = $this->Package_model->get_by_id($id);
        if ( ! $package) {
            $this->_json(array('success' => FALSE, 'message' => 'Package not found'), 404);
        }

        $history   = $this->Tracking_model->get_package_history($id);
        $handovers = $this->Handover_model->get_package_handovers($id);

        $this->_json(array(
            'success'   => TRUE,
            'package'   => $package,
            'history'   => $history,
            'handovers' => $handovers,
        ));
    }

    // ── POST /api/v1/packages/{id}/status ─────────────────────
    public function update_status($id)
    {
        if ( ! $this->_authenticate(array('admin','branch_staff','driver'))) return;

        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            $this->_json(array('success' => FALSE, 'message' => 'Method not allowed'), 405);
        }

        $package = $this->Package_model->get_by_id($id);
        if ( ! $package) {
            $this->_json(array('success' => FALSE, 'message' => 'Package not found'), 404);
        }

        $input  = json_decode($this->input->raw_input_stream, TRUE);
        $status = isset($input['status']) ? $input['status'] : '';
        $notes  = isset($input['notes'])  ? $input['notes']  : '';

        $allowed = array('pending','assigned_to_driver','picked_up','arrived_at_branch',
                         'in_transit','out_for_delivery','delivered','returned','cancelled');

        if ( ! in_array($status, $allowed)) {
            $this->_json(array('success' => FALSE, 'message' => 'Invalid status'), 422);
        }

        $this->Package_model->update_status($id, $status, $this->current_user['id'], $this->current_user['branch_id'], $notes);

        $this->_json(array('success' => TRUE, 'message' => 'Status updated'));
    }

    // ── GET /api/v1/driver/packages ───────────────────────────
    public function driver_packages()
    {
        if ( ! $this->_authenticate(array('driver'))) return;

        $packages = $this->Package_model->get_driver_packages($this->current_user['id']);

        $this->_json(array(
            'success'  => TRUE,
            'packages' => $packages,
        ));
    }

    // ── POST /api/v1/driver/handover ──────────────────────────
    public function driver_handover()
    {
        if ( ! $this->_authenticate(array('driver'))) return;

        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            $this->_json(array('success' => FALSE, 'message' => 'Method not allowed'), 405);
        }

        $input      = json_decode($this->input->raw_input_stream, TRUE);
        $pkg_id     = isset($input['package_id'])    ? (int)$input['package_id']    : 0;
        $type       = isset($input['handover_type']) ? $input['handover_type']       : '';
        $to_driver  = isset($input['to_driver_id'])  ? (int)$input['to_driver_id']  : 0;
        $to_branch  = isset($input['to_branch_id'])  ? (int)$input['to_branch_id']  : 0;
        $notes      = isset($input['notes'])         ? $input['notes']               : '';

        $package = $this->Package_model->get_by_id($pkg_id);
        if ( ! $package || $package['assigned_driver_id'] != $this->current_user['id']) {
            $this->_json(array('success' => FALSE, 'message' => 'Package not found or not assigned to you'), 403);
        }

        $handover_data = array(
            'package_id'     => $pkg_id,
            'from_driver_id' => $this->current_user['id'],
            'handover_type'  => $type,
            'notes'          => $notes,
        );

        if ($type === 'driver_to_driver' && $to_driver) {
            $handover_data['to_driver_id'] = $to_driver;
            $this->Package_model->assign_driver($pkg_id, $to_driver, $this->current_user['id']);
        } elseif ($type === 'driver_to_branch' && $to_branch) {
            $handover_data['to_branch_id'] = $to_branch;
            $this->Package_model->handover_to_branch($pkg_id, $to_branch);
        } else {
            $this->_json(array('success' => FALSE, 'message' => 'Invalid handover target'), 422);
        }

        $this->Handover_model->create($handover_data);
        $this->_json(array('success' => TRUE, 'message' => 'Handover recorded'));
    }
}
