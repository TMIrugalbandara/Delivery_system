<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller — KOTAXI Base Controller
 *
 * Lives in application/core/ so CI3 autoloads it before routing.
 * All protected controllers extend this class.
 *
 * CI3 rule: files in application/core/ named MY_*.php are loaded
 * automatically. The class inside MUST be named MY_Controller.
 */
class MY_Controller extends CI_Controller
{
    protected $current_user = NULL;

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
            $this->current_user = $this->User_model->get_by_id($user_id);
        }
    }

    // ── Auth guard ────────────────────────────────────────────
    protected function require_auth($roles = array())
    {
        if ( ! $this->current_user) {
            redirect('login');
            exit;
        }
        if ( ! empty($roles) && ! in_array($this->current_user['role'], $roles)) {
            show_error('Access Denied — You do not have permission to view this page.', 403);
            exit;
        }
    }

    // ── Layout renderer ───────────────────────────────────────
    protected function render($view, $data = array())
    {
        $data['current_user'] = $this->current_user;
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
            $result['response']
        );
        return $result['success'];
    }
}
