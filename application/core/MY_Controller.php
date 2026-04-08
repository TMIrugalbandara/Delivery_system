<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller — KOTAXI Base Controller
 * Roles: super_admin | admin | agent | driver
 *
 * Key helpers:
 *   is_super_admin()  — role === super_admin
 *   is_admin()        — role === super_admin OR admin
 *   is_agent()        — role === agent
 *   is_driver()       — role === driver
 *   agent_id()        — current user's ID when agent, else NULL
 *   apply_agent_scope($table_alias) — adds WHERE agent_id = X to query builder
 */
class MY_Controller extends CI_Controller
{
    protected $current_user  = NULL;

    // Convenience role flags set in __construct
    protected $logged_role   = NULL;
    protected $logged_id     = NULL;
    protected $logged_agent_id = NULL; // non-null only when role === agent

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array(
            'User_model',
            'Package_model',
            'Branch_model',
            'Tracking_model',
            'Handover_model',
            'Sms_log_model',
        ));
        $this->load->helper('sms');

        $user_id = $this->session->userdata('user_id');
        if ($user_id) {
            $this->current_user      = $this->User_model->get_by_id($user_id);
            $this->logged_role       = $this->current_user['role']      ?? NULL;
            $this->logged_id         = $this->current_user['id']        ?? NULL;
            $this->logged_agent_id   = ($this->logged_role === 'agent') ? $this->logged_id : NULL;
        }
    }

    // ── Role helpers ─────────────────────────────────────────
    protected function is_super_admin()
    {
        return $this->logged_role === 'super_admin';
    }

    protected function is_admin()
    {
        return in_array($this->logged_role, array('super_admin', 'admin'));
    }

    protected function is_agent()
    {
        return $this->logged_role === 'agent';
    }

    protected function is_driver()
    {
        return $this->logged_role === 'driver';
    }

    // ── Agent scope helper ───────────────────────────────────
    /**
     * Adds WHERE agent_id = $logged_id to the active query when the
     * logged-in user is an agent. Call this on every listing query.
     *
     * @param string $alias  Optional table alias prefix e.g. 'p' → p.agent_id
     */
    protected function apply_agent_scope($alias = '')
    {
        if ($this->is_agent()) {
            $col = $alias ? "{$alias}.agent_id" : 'agent_id';
            $this->db->where($col, $this->logged_id);
        }
    }

    // ── Auth guard ────────────────────────────────────────────
    protected function require_auth($roles = array())
    {
        if ( ! $this->current_user) {
            redirect('login');
            exit;
        }
        if ( ! empty($roles) && ! in_array($this->logged_role, $roles)) {
            show_error('Access Denied — You do not have permission to view this page.', 403);
            exit;
        }
    }

    // ── Layout renderer ───────────────────────────────────────
    protected function render($view, $data = array())
    {
        $data['current_user']    = $this->current_user;
        $data['logged_role']     = $this->logged_role;
        $data['logged_agent_id'] = $this->logged_agent_id;

        // Role boolean helpers — available as $var in every view
        $data['_is_super_admin'] = $this->is_super_admin();
        $data['_is_admin']       = $this->is_admin();
        $data['_is_agent']       = $this->is_agent();
        $data['_is_driver']      = $this->is_driver();
        $data['_is_staff']       = in_array($this->logged_role,
                                       array('super_admin', 'admin', 'agent'));

        $this->load->view('templates/header', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer', $data);
    }

    // ── SMS helper ────────────────────────────────────────────
    protected function send_sms_notification($package_id, $phone, $message)
    {
        $result = kotaxi_send_sms($phone, $message);
        $this->Sms_log_model->log(
            $package_id,
            $phone,
            $message,
            $result['success'] ? 'sent' : 'failed',
            $result['response'],
            $this->logged_agent_id   // agent_id passed to SMS log
        );
        return $result['success'];
    }
}
