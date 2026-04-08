<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AuthController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(array('session', 'form_validation'));
        $this->load->helper('url');
    }

    public function index()
    {
        redirect('login');
    }

    public function login()
    {
        if ($this->session->userdata('user_id')) {
            $this->_redirect_by_role($this->session->userdata('role'));
        }
        $this->load->view('auth/login', array('error' => NULL));
    }

    public function login_post()
    {
        $this->form_validation->set_rules('email',    'Email',    'required|valid_email|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login', array('error' => validation_errors()));
            return;
        }

        $email    = $this->input->post('email',    TRUE);
        $password = $this->input->post('password', TRUE);
        $user     = $this->User_model->get_by_email($email);

        if ( ! $user || ! $this->User_model->verify_password($password, $user['password'])) {
            $this->load->view('auth/login', array('error' => 'Invalid email or password.'));
            return;
        }
        if ( ! $user['is_active']) {
            $this->load->view('auth/login', array('error' => 'Your account has been disabled.'));
            return;
        }

        $this->session->set_userdata(array(
            'user_id'    => $user['id'],
            'full_name'  => $user['full_name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'branch_id'  => $user['branch_id'],
            'agent_id'   => $user['agent_id'],   // stored in session for quick access
        ));

        $this->_redirect_by_role($user['role']);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }

    private function _redirect_by_role($role)
    {
        switch ($role) {
            case 'super_admin':
            case 'admin':
            case 'agent':
                redirect('admin/dashboard');
                break;
            case 'driver':
                redirect('driver/dashboard');
                break;
            default:
                redirect('track');
        }
    }
}
