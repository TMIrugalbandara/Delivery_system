<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * AdminController
 * Accessible by: super_admin, admin, agent
 * Data scoping:
 *   super_admin / admin → see ALL records
 *   agent               → see only records where agent_id = their ID
 */
class AdminController extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_auth(array('super_admin', 'admin', 'agent'));
    }

    // ── Dashboard ─────────────────────────────────────────────
    public function dashboard()
    {
        $agent_id = $this->logged_agent_id; // NULL for admin/super_admin

        $stats  = $this->Package_model->get_stats_by_status($agent_id);
        $totals = array();
        foreach ($stats as $s) {
            $totals[$s['status']] = $s['total'];
        }

        $data = array(
            'totals'     => $totals,
            'recent'     => $this->Package_model->get_all(
                               $this->_pkg_filters(), 10),
            'daily'      => $this->Package_model->get_daily_counts(7, $agent_id),
            'page_title' => 'Dashboard',
        );
        $this->render('admin/dashboard', $data);
    }

    // ── Packages ──────────────────────────────────────────────
    public function packages()
    {
        $filters = $this->_pkg_filters(array(
            'status'    => $this->input->get('status',    TRUE),
            'search'    => $this->input->get('search',    TRUE),
            'branch_id' => $this->input->get('branch_id', TRUE),
        ));

        $page   = max(1, (int)$this->input->get('page'));
        $limit  = 20;
        $offset = ($page - 1) * $limit;

        $data = array(
            'packages'   => $this->Package_model->get_all($filters, $limit, $offset),
            'total'      => $this->Package_model->count_all($filters),
            'filters'    => $filters,
            'page'       => $page,
            'limit'      => $limit,
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'All Packages',
        );
        $this->render('admin/packages_list', $data);
    }

    // ── Add Package ───────────────────────────────────────────
    public function add_package()
    {
        $data = array(
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'Add Package',
            'error'      => NULL,
        );
        $this->render('admin/package_add', $data);
    }

    public function add_package_post()
    {
        $this->form_validation->set_rules('sender_name',     'Sender Name',     'required|trim');
        $this->form_validation->set_rules('sender_phone',    'Sender Phone',    'required|trim');
        $this->form_validation->set_rules('sender_address',  'Sender Address',  'required|trim');
        $this->form_validation->set_rules('receiver_name',   'Receiver Name',   'required|trim');
        $this->form_validation->set_rules('receiver_phone',  'Receiver Phone',  'required|trim');
        $this->form_validation->set_rules('receiver_address','Receiver Address','required|trim');
        $this->form_validation->set_rules('receiver_city',   'Receiver City',   'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->render('admin/package_add', array(
                'branches'   => $this->Branch_model->get_all(),
                'page_title' => 'Add Package',
                'error'      => validation_errors(),
            ));
            return;
        }

        $branch_id = $this->current_user['branch_id']
                   ?: (int)$this->input->post('origin_branch_id');

        $pkg_data = array(
            // Agent scoping — agent stores their own ID; admin stores NULL
            'agent_id'          => $this->logged_agent_id,
            'sender_name'       => $this->input->post('sender_name',     TRUE),
            'sender_phone'      => $this->input->post('sender_phone',    TRUE),
            'sender_address'    => $this->input->post('sender_address',  TRUE),
            'receiver_name'     => $this->input->post('receiver_name',   TRUE),
            'receiver_phone'    => $this->input->post('receiver_phone',  TRUE),
            'receiver_address'  => $this->input->post('receiver_address',TRUE),
            'receiver_city'     => $this->input->post('receiver_city',   TRUE),
            'description'       => $this->input->post('description',     TRUE),
            'weight_kg'         => (float)$this->input->post('weight_kg'),
            'dimensions'        => $this->input->post('dimensions',      TRUE),
            'declared_value'    => (float)$this->input->post('declared_value'),
            'delivery_fee'      => (float)$this->input->post('delivery_fee'),
            'payment_status'    => $this->input->post('payment_status',  TRUE) ?: 'pending',
            'package_type'      => $this->input->post('package_type',    TRUE) ?: 'parcel',
            'notes'             => $this->input->post('notes',           TRUE),
            'origin_branch_id'  => $branch_id,
            'current_branch_id' => $branch_id,
            'created_by'        => $this->logged_id,
            'status'            => 'pending',
        );

        $tracking = $this->Package_model->create($pkg_data);

        if ($tracking) {
            $pkg = $this->Package_model->get_by_tracking($tracking);
            $msg = "KOTAXI: Package registered. Tracking: {$tracking}. Track: "
                 . base_url("track/{$tracking}");
            $this->send_sms_notification($pkg['id'], $pkg_data['sender_phone'], $msg);
            $this->session->set_flashdata('success',
                "Package created! Tracking: <strong>{$tracking}</strong>");
            redirect('admin/packages');
        } else {
            $this->render('admin/package_add', array(
                'branches'   => $this->Branch_model->get_all(),
                'page_title' => 'Add Package',
                'error'      => 'Failed to save package.',
            ));
        }
    }

    // ── View Package ──────────────────────────────────────────
    public function view_package($id)
    {
        $package = $this->_get_package_or_403($id);

        $data = array(
            'package'    => $package,
            'history'    => $this->Tracking_model->get_package_history($id),
            'handovers'  => $this->Handover_model->get_package_handovers($id),
            'drivers'    => $this->User_model->get_drivers($this->logged_agent_id),
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'Package: ' . $package['tracking_number'],
        );
        $this->render('admin/package_view', $data);
    }

    // ── Assign Driver ─────────────────────────────────────────
    public function assign_driver($id)
    {
        $package = $this->_get_package_or_403($id);
        $data = array(
            'package'    => $package,
            'drivers'    => $this->User_model->get_drivers($this->logged_agent_id),
            'page_title' => 'Assign Driver',
        );
        $this->render('admin/assign_driver', $data);
    }

    public function assign_driver_post($id)
    {
        $this->_get_package_or_403($id); // access check

        $driver_id = (int)$this->input->post('driver_id');
        if ( ! $driver_id) {
            $this->session->set_flashdata('error', 'Please select a driver.');
            redirect('admin/packages/assign/' . $id);
            return;
        }

        // Agents can only assign their own drivers
        if ($this->is_agent()
            && ! $this->User_model->driver_belongs_to_agent($driver_id, $this->logged_id)) {
            show_error('You can only assign your own drivers.', 403);
            return;
        }

        $this->Package_model->assign_driver($id, $driver_id, $this->logged_id);

        $pkg    = $this->Package_model->get_by_id($id);
        $driver = $this->User_model->get_by_id($driver_id);
        $msg    = "KOTAXI: Package {$pkg['tracking_number']} assigned to {$driver['full_name']}.";
        $this->send_sms_notification($id, $pkg['sender_phone'], $msg);

        $this->session->set_flashdata('success', 'Driver assigned successfully.');
        redirect('admin/packages/view/' . $id);
    }

    // ── Update Status ─────────────────────────────────────────
    public function update_status($id)
    {
        $this->_get_package_or_403($id); // access check

        $status    = $this->input->post('status',    TRUE);
        $notes     = $this->input->post('notes',     TRUE);
        $branch_id = (int)$this->input->post('branch_id') ?: $this->current_user['branch_id'];

        $this->Package_model->update_status($id, $status, $this->logged_id, $branch_id, $notes);

        $pkg = $this->Package_model->get_by_id($id);
        if ($status === 'out_for_delivery') {
            $msg = "KOTAXI: {$pkg['tracking_number']} is out for delivery!";
            $this->send_sms_notification($id, $pkg['receiver_phone'], $msg);
        } elseif ($status === 'delivered') {
            $msg = "KOTAXI: {$pkg['tracking_number']} has been delivered. Thank you!";
            $this->send_sms_notification($id, $pkg['receiver_phone'], $msg);
        }

        $this->session->set_flashdata('success', 'Status updated.');
        redirect('admin/packages/view/' . $id);
    }

    // ── Branches (super_admin & admin only) ───────────────────
    public function branches()
    {
        $this->require_auth(array('super_admin', 'admin'));
        $this->render('admin/branches', array(
            'branches'   => $this->Branch_model->get_all(FALSE),
            'page_title' => 'Branches',
        ));
    }

    public function add_branch()
    {
        $this->require_auth(array('super_admin', 'admin'));
        $this->render('admin/branch_add', array('page_title' => 'Add Branch', 'error' => NULL));
    }

    public function add_branch_post()
    {
        $this->require_auth(array('super_admin', 'admin'));
        $this->form_validation->set_rules('name',    'Branch Name', 'required|trim');
        $this->form_validation->set_rules('address', 'Address',     'required|trim');
        $this->form_validation->set_rules('city',    'City',        'required|trim');
        $this->form_validation->set_rules('phone',   'Phone',       'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->render('admin/branch_add',
                array('page_title' => 'Add Branch', 'error' => validation_errors()));
            return;
        }
        $this->Branch_model->create(array(
            'name'         => $this->input->post('name',         TRUE),
            'address'      => $this->input->post('address',      TRUE),
            'city'         => $this->input->post('city',         TRUE),
            'phone'        => $this->input->post('phone',        TRUE),
            'manager_name' => $this->input->post('manager_name', TRUE),
        ));
        $this->session->set_flashdata('success', 'Branch added.');
        redirect('admin/branches');
    }

    // ── Users ─────────────────────────────────────────────────
    /**
     * Agents see only their own drivers.
     * Admin/super_admin see all users.
     */
    public function users()
    {
        if ($this->is_agent()) {
            // Agents only manage their own drivers
            $users = $this->User_model->get_drivers($this->logged_id);
        } else {
            $users = $this->User_model->get_all();
        }
        $this->render('admin/users', array(
            'users'      => $users,
            'page_title' => $this->is_agent() ? 'My Drivers' : 'All Users',
        ));
    }

    public function add_user()
    {
        // Agents can only add drivers
        $allowed_roles = $this->_allowed_roles_for_creation();
        $this->render('admin/user_add', array(
            'branches'      => $this->Branch_model->get_all(),
            'allowed_roles' => $allowed_roles,
            'page_title'    => $this->is_agent() ? 'Add Driver' : 'Add User',
            'error'         => NULL,
        ));
    }

    public function add_user_post()
    {
        $allowed_roles = $this->_allowed_roles_for_creation();

        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
        $this->form_validation->set_rules('email',     'Email',     'required|valid_email|trim');
        $this->form_validation->set_rules('phone',     'Phone',     'required|trim');
        $this->form_validation->set_rules('password',  'Password',  'required|min_length[6]');
        $this->form_validation->set_rules('role',      'Role',
            'required|in_list[' . implode(',', $allowed_roles) . ']');

        if ($this->form_validation->run() === FALSE) {
            $this->render('admin/user_add', array(
                'branches'      => $this->Branch_model->get_all(),
                'allowed_roles' => $allowed_roles,
                'page_title'    => $this->is_agent() ? 'Add Driver' : 'Add User',
                'error'         => validation_errors(),
            ));
            return;
        }

        $role      = $this->input->post('role', TRUE);
        $agent_id  = NULL;

        // Agents can only create drivers, and those drivers are owned by the agent
        if ($this->is_agent()) {
            $role     = 'driver';
            $agent_id = $this->logged_id;
        }

        $this->User_model->create(array(
            'full_name' => $this->input->post('full_name', TRUE),
            'email'     => $this->input->post('email',     TRUE),
            'phone'     => $this->input->post('phone',     TRUE),
            'password'  => $this->input->post('password'),
            'role'      => $role,
            'agent_id'  => $agent_id,
            'branch_id' => (int)$this->input->post('branch_id') ?: NULL,
        ));

        $this->session->set_flashdata('success', 'User created successfully.');
        redirect('admin/users');
    }

    // ── Reports ───────────────────────────────────────────────
    public function reports()
    {
        $agent_id = $this->logged_agent_id;
        $this->render('admin/reports', array(
            'stats'      => $this->Package_model->get_stats_by_status($agent_id),
            'daily'      => $this->Package_model->get_daily_counts(30, $agent_id),
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'Reports',
        ));
    }

    // ── SMS Logs ──────────────────────────────────────────────
    public function sms_logs()
    {
        $this->render('admin/sms_logs', array(
            'logs'       => $this->Sms_log_model->get_all($this->logged_agent_id),
            'page_title' => 'SMS Logs',
        ));
    }

    // ── Private helpers ───────────────────────────────────────

    /**
     * Build the filters array, always injecting agent_id when logged in as agent.
     */
    private function _pkg_filters($extra = array())
    {
        $filters = $extra;
        if ($this->is_agent()) {
            $filters['agent_id'] = $this->logged_id;
        }
        return $filters;
    }

    /**
     * Fetch a package by ID and ensure the current user has access.
     * Agents can only access packages they own (agent_id = their ID).
     */
    private function _get_package_or_403($id)
    {
        $package = $this->Package_model->get_by_id($id);
        if ( ! $package) show_404();

        if ($this->is_agent()
            && (int)$package['agent_id'] !== (int)$this->logged_id) {
            show_error('Access Denied — This package does not belong to your account.', 403);
            exit;
        }
        return $package;
    }

    /**
     * Roles an agent can create = only driver.
     * Admin/super_admin can create any role.
     */
    private function _allowed_roles_for_creation()
    {
        if ($this->is_agent()) {
            return array('driver');
        }
        if ($this->is_super_admin()) {
            return array('super_admin', 'admin', 'agent', 'driver');
        }
        // admin
        return array('admin', 'agent', 'driver');
    }
}
