<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * PackageController
 * Handles package creation and status updates for staff/admin.
 */
class PackageController extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_auth(array('admin','branch_staff'));
    }

    // ── List ──────────────────────────────────────────────────
    public function index()
    {
        $filters = array(
            'status'    => $this->input->get('status',    TRUE),
            'search'    => $this->input->get('search',    TRUE),
            'branch_id' => $this->current_user['role'] !== 'admin'
                           ? $this->current_user['branch_id']
                           : $this->input->get('branch_id', TRUE),
        );

        $page   = (int)$this->input->get('page') ?: 1;
        $limit  = 20;
        $offset = ($page - 1) * $limit;

        $data = array(
            'packages'   => $this->Package_model->get_all($filters, $limit, $offset),
            'total'      => $this->Package_model->count_all($filters),
            'filters'    => $filters,
            'page'       => $page,
            'limit'      => $limit,
            'page_title' => 'Packages',
        );

        $this->render('admin/packages_list', $data);
    }

    // ── Add (GET) ─────────────────────────────────────────────
    public function add()
    {
        $data = array(
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'Add New Package',
            'error'      => NULL,
        );
        $this->render('admin/package_add', $data);
    }

    // ── Add (POST) ────────────────────────────────────────────
    public function add_post()
    {
        $this->form_validation->set_rules('sender_name',     'Sender Name',     'required|trim|max_length[150]');
        $this->form_validation->set_rules('sender_phone',    'Sender Phone',    'required|trim|max_length[20]');
        $this->form_validation->set_rules('sender_address',  'Sender Address',  'required|trim');
        $this->form_validation->set_rules('receiver_name',   'Receiver Name',   'required|trim|max_length[150]');
        $this->form_validation->set_rules('receiver_phone',  'Receiver Phone',  'required|trim|max_length[20]');
        $this->form_validation->set_rules('receiver_address','Receiver Address','required|trim');
        $this->form_validation->set_rules('receiver_city',   'Receiver City',   'required|trim|max_length[100]');
        $this->form_validation->set_rules('package_type',    'Package Type',    'required|in_list[document,parcel,fragile,perishable]');
        $this->form_validation->set_rules('payment_status',  'Payment Status',  'required|in_list[pending,paid,cod]');

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'branches'   => $this->Branch_model->get_all(),
                'page_title' => 'Add New Package',
                'error'      => validation_errors(),
            );
            $this->render('admin/package_add', $data);
            return;
        }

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
            'payment_status'    => $this->input->post('payment_status',  TRUE),
            'package_type'      => $this->input->post('package_type',    TRUE),
            'notes'             => $this->input->post('notes',           TRUE),
            'origin_branch_id'  => $this->current_user['branch_id'] ?: (int)$this->input->post('origin_branch_id'),
            'current_branch_id' => $this->current_user['branch_id'] ?: (int)$this->input->post('origin_branch_id'),
            'created_by'        => $this->current_user['id'],
            'status'            => 'pending',
        );

        $tracking = $this->Package_model->create($pkg_data);

        if ($tracking) {
            // SMS to sender
            $pkg_saved = $this->Package_model->get_by_tracking($tracking);
            $sms_msg   = "KOTAXI: Your package has been registered. Tracking: {$tracking}. Track at: " . base_url('track/' . $tracking);
            $this->send_sms_notification(
                $pkg_saved['id'],
                $pkg_data['sender_phone'],
                $sms_msg
            );

            $this->session->set_flashdata('success', "Package created! Tracking #: <strong>{$tracking}</strong>");
            redirect('admin/packages');
        } else {
            $data = array(
                'branches'   => $this->Branch_model->get_all(),
                'page_title' => 'Add New Package',
                'error'      => 'Failed to create package. Please try again.',
            );
            $this->render('admin/package_add', $data);
        }
    }

    // ── View ──────────────────────────────────────────────────
    public function view($id)
    {
        $package  = $this->Package_model->get_by_id($id);
        if ( ! $package) show_404();

        $history   = $this->Tracking_model->get_package_history($id);
        $handovers = $this->Handover_model->get_package_handovers($id);
        $drivers   = $this->User_model->get_drivers();

        $data = array(
            'package'    => $package,
            'history'    => $history,
            'handovers'  => $handovers,
            'drivers'    => $drivers,
            'page_title' => 'Package: ' . $package['tracking_number'],
        );
        $this->render('admin/package_view', $data);
    }

    // ── Update Status (POST) ──────────────────────────────────
    public function update_status_post($id)
    {
        $package = $this->Package_model->get_by_id($id);
        if ( ! $package) show_404();

        $status    = $this->input->post('status',    TRUE);
        $notes     = $this->input->post('notes',     TRUE);
        $branch_id = $this->input->post('branch_id', TRUE) ?: $this->current_user['branch_id'];

        $this->Package_model->update_status($id, $status, $this->current_user['id'], $branch_id, $notes);

        if ($status === 'delivered') {
            $msg = "KOTAXI: Your package {$package['tracking_number']} has been delivered. Thank you!";
            $this->send_sms_notification($id, $package['receiver_phone'], $msg);
        } elseif ($status === 'out_for_delivery') {
            $msg = "KOTAXI: Your package {$package['tracking_number']} is out for delivery. Driver will arrive soon.";
            $this->send_sms_notification($id, $package['receiver_phone'], $msg);
        }

        $this->session->set_flashdata('success', 'Package status updated successfully.');
        redirect('admin/packages/view/' . $id);
    }
}
