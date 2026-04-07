<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * AdminController
 * Admin/Branch dashboard, user management, branch management, reports.
 */
class AdminController extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_auth(array('admin','branch_staff'));
    }

    // ── Dashboard ─────────────────────────────────────────────
    public function dashboard()
    {
        $stats  = $this->Package_model->get_stats_by_status();
        $totals = array();
        foreach ($stats as $s) {
            $totals[$s['status']] = $s['total'];
        }

        $data = array(
            'totals'     => $totals,
            'recent'     => $this->Package_model->get_all(array(), 10),
            'daily'      => $this->Package_model->get_daily_counts(7),
            'page_title' => 'Dashboard',
        );
        $this->render('admin/dashboard', $data);
    }

    // ── Packages ──────────────────────────────────────────────
    public function packages()
    {
        $filters = array(
            'status'    => $this->input->get('status',    TRUE),
            'search'    => $this->input->get('search',    TRUE),
            'branch_id' => $this->current_user['role'] !== 'admin'
                           ? $this->current_user['branch_id']
                           : $this->input->get('branch_id', TRUE),
        );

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
        // Delegate to PackageController logic
        $this->load->library('form_validation');
        $this->form_validation->set_rules('sender_name',     'Sender Name',     'required|trim');
        $this->form_validation->set_rules('sender_phone',    'Sender Phone',    'required|trim');
        $this->form_validation->set_rules('sender_address',  'Sender Address',  'required|trim');
        $this->form_validation->set_rules('receiver_name',   'Receiver Name',   'required|trim');
        $this->form_validation->set_rules('receiver_phone',  'Receiver Phone',  'required|trim');
        $this->form_validation->set_rules('receiver_address','Receiver Address','required|trim');
        $this->form_validation->set_rules('receiver_city',   'Receiver City',   'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'branches'   => $this->Branch_model->get_all(),
                'page_title' => 'Add Package',
                'error'      => validation_errors(),
            );
            $this->render('admin/package_add', $data);
            return;
        }

        $branch_id = $this->current_user['branch_id'] ?: (int)$this->input->post('origin_branch_id');

        $pkg_data = array(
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
            'created_by'        => $this->current_user['id'],
            'status'            => 'pending',
        );

        $tracking = $this->Package_model->create($pkg_data);

        if ($tracking) {
            $pkg   = $this->Package_model->get_by_tracking($tracking);
            $msg   = "KOTAXI: Package registered. Tracking: {$tracking}. Track: " . base_url("track/{$tracking}");
            $this->send_sms_notification($pkg['id'], $pkg_data['sender_phone'], $msg);

            $this->session->set_flashdata('success', "Package created! Tracking: <strong>{$tracking}</strong>");
            redirect('admin/packages');
        } else {
            $data = array(
                'branches'   => $this->Branch_model->get_all(),
                'page_title' => 'Add Package',
                'error'      => 'Failed to save package.',
            );
            $this->render('admin/package_add', $data);
        }
    }

    // ── View Package ──────────────────────────────────────────
    public function view_package($id)
    {
        $package = $this->Package_model->get_by_id($id);
        if ( ! $package) show_404();

        $data = array(
            'package'    => $package,
            'history'    => $this->Tracking_model->get_package_history($id),
            'handovers'  => $this->Handover_model->get_package_handovers($id),
            'drivers'    => $this->User_model->get_drivers(),
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'Package: ' . $package['tracking_number'],
        );
        $this->render('admin/package_view', $data);
    }

    // ── Assign Driver ─────────────────────────────────────────
    public function assign_driver($id)
    {
        $package = $this->Package_model->get_by_id($id);
        if ( ! $package) show_404();

        $data = array(
            'package'    => $package,
            'drivers'    => $this->User_model->get_drivers(),
            'page_title' => 'Assign Driver',
        );
        $this->render('admin/assign_driver', $data);
    }

    public function assign_driver_post($id)
    {
        $driver_id = (int)$this->input->post('driver_id');
        if ( ! $driver_id) {
            $this->session->set_flashdata('error', 'Please select a driver.');
            redirect('admin/packages/assign/' . $id);
            return;
        }

        $this->Package_model->assign_driver($id, $driver_id, $this->current_user['id']);

        $pkg    = $this->Package_model->get_by_id($id);
        $driver = $this->User_model->get_by_id($driver_id);
        $msg    = "KOTAXI: Package {$pkg['tracking_number']} has been assigned to driver {$driver['full_name']}.";
        $this->send_sms_notification($id, $pkg['sender_phone'], $msg);

        $this->session->set_flashdata('success', 'Driver assigned successfully.');
        redirect('admin/packages/view/' . $id);
    }

    // ── Update Status ─────────────────────────────────────────
    public function update_status($id)
    {
        $status    = $this->input->post('status',    TRUE);
        $notes     = $this->input->post('notes',     TRUE);
        $branch_id = (int)$this->input->post('branch_id') ?: $this->current_user['branch_id'];

        $this->Package_model->update_status($id, $status, $this->current_user['id'], $branch_id, $notes);

        $pkg = $this->Package_model->get_by_id($id);
        if ($status === 'out_for_delivery') {
            $msg = "KOTAXI: {$pkg['tracking_number']} is out for delivery!";
            $this->send_sms_notification($id, $pkg['receiver_phone'], $msg);
        } elseif ($status === 'delivered') {
            $msg = "KOTAXI: {$pkg['tracking_number']} has been delivered. Thank you for choosing KOTAXI!";
            $this->send_sms_notification($id, $pkg['receiver_phone'], $msg);
        }

        $this->session->set_flashdata('success', 'Status updated.');
        redirect('admin/packages/view/' . $id);
    }

    // ── Branches ──────────────────────────────────────────────
    public function branches()
    {
        $this->require_auth(array('admin'));
        $data = array(
            'branches'   => $this->Branch_model->get_all(FALSE),
            'page_title' => 'Branches',
        );
        $this->render('admin/branches', $data);
    }

    public function add_branch()
    {
        $this->require_auth(array('admin'));
        $this->render('admin/branch_add', array('page_title' => 'Add Branch', 'error' => NULL));
    }

    public function add_branch_post()
    {
        $this->require_auth(array('admin'));
        $this->form_validation->set_rules('name',    'Branch Name', 'required|trim');
        $this->form_validation->set_rules('address', 'Address',     'required|trim');
        $this->form_validation->set_rules('city',    'City',        'required|trim');
        $this->form_validation->set_rules('phone',   'Phone',       'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->render('admin/branch_add', array('page_title' => 'Add Branch', 'error' => validation_errors()));
            return;
        }

        $this->Branch_model->create(array(
            'name'         => $this->input->post('name',         TRUE),
            'address'      => $this->input->post('address',      TRUE),
            'city'         => $this->input->post('city',         TRUE),
            'phone'        => $this->input->post('phone',        TRUE),
            'manager_name' => $this->input->post('manager_name', TRUE),
        ));

        $this->session->set_flashdata('success', 'Branch added successfully.');
        redirect('admin/branches');
    }

    // ── Users ─────────────────────────────────────────────────
    public function users()
    {
        $this->require_auth(array('admin'));
        $data = array(
            'users'      => $this->User_model->get_all(),
            'page_title' => 'Users',
        );
        $this->render('admin/users', $data);
    }

    public function add_user()
    {
        $this->require_auth(array('admin'));
        $data = array(
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'Add User',
            'error'      => NULL,
        );
        $this->render('admin/user_add', $data);
    }

    public function add_user_post()
    {
        $this->require_auth(array('admin'));
        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
        $this->form_validation->set_rules('email',     'Email',     'required|valid_email|trim');
        $this->form_validation->set_rules('phone',     'Phone',     'required|trim');
        $this->form_validation->set_rules('password',  'Password',  'required|min_length[6]');
        $this->form_validation->set_rules('role',      'Role',      'required|in_list[admin,branch_staff,driver,customer]');

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'branches'   => $this->Branch_model->get_all(),
                'page_title' => 'Add User',
                'error'      => validation_errors(),
            );
            $this->render('admin/user_add', $data);
            return;
        }

        $this->User_model->create(array(
            'full_name' => $this->input->post('full_name', TRUE),
            'email'     => $this->input->post('email',     TRUE),
            'phone'     => $this->input->post('phone',     TRUE),
            'password'  => $this->input->post('password'),
            'role'      => $this->input->post('role',      TRUE),
            'branch_id' => (int)$this->input->post('branch_id') ?: NULL,
        ));

        $this->session->set_flashdata('success', 'User created successfully.');
        redirect('admin/users');
    }

    // ── Reports ───────────────────────────────────────────────
    public function reports()
    {
        $data = array(
            'stats'      => $this->Package_model->get_stats_by_status(),
            'daily'      => $this->Package_model->get_daily_counts(30),
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'Reports',
        );
        $this->render('admin/reports', $data);
    }

    // ── SMS Logs ──────────────────────────────────────────────
    public function sms_logs()
    {
        $data = array(
            'logs'       => $this->Sms_log_model->get_all(),
            'page_title' => 'SMS Logs',
        );
        $this->render('admin/sms_logs', $data);
    }
}
