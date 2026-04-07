<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * DriverController
 * Driver dashboard, status updates, package handovers.
 */
class DriverController extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_auth(array('driver'));
    }

    // ── Dashboard ─────────────────────────────────────────────
    public function dashboard()
    {
        $driver_id = $this->current_user['id'];
        $packages  = $this->Package_model->get_driver_packages($driver_id);

        // Group by status
        $grouped = array(
            'assigned_to_driver' => array(),
            'picked_up'          => array(),
            'out_for_delivery'   => array(),
            'other'              => array(),
        );

        foreach ($packages as $pkg) {
            if (array_key_exists($pkg['status'], $grouped)) {
                $grouped[$pkg['status']][] = $pkg;
            } else {
                $grouped['other'][] = $pkg;
            }
        }

        $data = array(
            'packages'   => $packages,
            'grouped'    => $grouped,
            'page_title' => 'Driver Dashboard',
        );
        $this->render('driver/dashboard', $data);
    }

    // ── View Package ──────────────────────────────────────────
    public function view_package($id)
    {
        $package = $this->Package_model->get_by_id($id);
        if ( ! $package || $package['assigned_driver_id'] != $this->current_user['id']) {
            show_error('Access Denied or Package Not Found', 403);
        }

        $data = array(
            'package'    => $package,
            'history'    => $this->Tracking_model->get_package_history($id),
            'handovers'  => $this->Handover_model->get_package_handovers($id),
            'drivers'    => $this->User_model->get_drivers(),
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => $package['tracking_number'],
        );
        $this->render('driver/package_view', $data);
    }

    // ── Update Status ─────────────────────────────────────────
    public function update_status_post($id)
    {
        $package = $this->Package_model->get_by_id($id);
        if ( ! $package || $package['assigned_driver_id'] != $this->current_user['id']) {
            show_error('Access Denied', 403);
        }

        $allowed = array('picked_up','out_for_delivery','delivered','arrived_at_branch');
        $status  = $this->input->post('status', TRUE);
        $notes   = $this->input->post('notes',  TRUE);

        if ( ! in_array($status, $allowed)) {
            $this->session->set_flashdata('error', 'Invalid status.');
            redirect('driver/package/' . $id);
            return;
        }

        $branch_id = $this->current_user['branch_id'];
        $this->Package_model->update_status($id, $status, $this->current_user['id'], $branch_id, $notes);

        if ($status === 'out_for_delivery') {
            $msg = "KOTAXI: {$package['tracking_number']} is out for delivery. Expect delivery soon!";
            $this->send_sms_notification($id, $package['receiver_phone'], $msg);
        } elseif ($status === 'delivered') {
            $msg = "KOTAXI: {$package['tracking_number']} delivered successfully. Thank you for choosing KOTAXI!";
            $this->send_sms_notification($id, $package['receiver_phone'], $msg);
        }

        $this->session->set_flashdata('success', 'Status updated successfully.');
        redirect('driver/dashboard');
    }

    // ── Handover ──────────────────────────────────────────────
    public function handover($id)
    {
        $package = $this->Package_model->get_by_id($id);
        if ( ! $package || $package['assigned_driver_id'] != $this->current_user['id']) {
            show_error('Access Denied', 403);
        }

        $data = array(
            'package'    => $package,
            'drivers'    => $this->User_model->get_drivers(),
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'Handover Package',
        );
        $this->render('driver/handover', $data);
    }

    public function handover_post($id)
    {
        $package = $this->Package_model->get_by_id($id);
        if ( ! $package || $package['assigned_driver_id'] != $this->current_user['id']) {
            show_error('Access Denied', 403);
        }

        $type        = $this->input->post('handover_type', TRUE);
        $to_driver   = (int)$this->input->post('to_driver_id');
        $to_branch   = (int)$this->input->post('to_branch_id');
        $notes       = $this->input->post('notes', TRUE);
        $driver_id   = $this->current_user['id'];

        $valid_types = array('driver_to_driver','driver_to_branch');
        if ( ! in_array($type, $valid_types)) {
            $this->session->set_flashdata('error', 'Invalid handover type.');
            redirect('driver/handover/' . $id);
            return;
        }

        // Create handover record
        $handover_data = array(
            'package_id'     => $id,
            'from_driver_id' => $driver_id,
            'handover_type'  => $type,
            'notes'          => $notes,
        );

        if ($type === 'driver_to_driver' && $to_driver) {
            $handover_data['to_driver_id'] = $to_driver;
            // Reassign package to new driver
            $this->Package_model->assign_driver($id, $to_driver, $driver_id);
            $status_note = 'Handed over to another driver.';
        } elseif ($type === 'driver_to_branch' && $to_branch) {
            $handover_data['to_branch_id'] = $to_branch;
            // Update package location via model
            $this->Package_model->handover_to_branch($id, $to_branch);
            $status_note = 'Handed over to branch.';
        } else {
            $this->session->set_flashdata('error', 'Please select a valid target driver or branch.');
            redirect('driver/handover/' . $id);
            return;
        }

        $this->Handover_model->create($handover_data);

        // Add tracking history
        $this->Tracking_model->add_history(array(
            'package_id' => $id,
            'updated_by' => $driver_id,
            'branch_id'  => $to_branch ?: NULL,
            'status'     => isset($status_note) && $type === 'driver_to_branch' ? 'arrived_at_branch' : 'in_transit',
            'notes'      => $status_note,
        ));

        $this->session->set_flashdata('success', 'Package handed over successfully.');
        redirect('driver/dashboard');
    }
}
