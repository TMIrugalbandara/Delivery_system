<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * DriverController
 * Accessible by: driver only.
 * Drivers see only packages assigned to themselves.
 * Handover targets (other drivers/branches) are determined by
 * the agent who owns this driver — or all if no agent owner.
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
        $packages = $this->Package_model->get_driver_packages($this->logged_id);

        $grouped = array(
            'assigned_to_driver' => array(),
            'picked_up'          => array(),
            'out_for_delivery'   => array(),
            'other'              => array(),
        );
        foreach ($packages as $pkg) {
            $key = array_key_exists($pkg['status'], $grouped) ? $pkg['status'] : 'other';
            $grouped[$key][] = $pkg;
        }

        $this->render('driver/dashboard', array(
            'packages'   => $packages,
            'grouped'    => $grouped,
            'page_title' => 'My Deliveries',
        ));
    }

    // ── View Package ──────────────────────────────────────────
    public function view_package($id)
    {
        $package = $this->_get_assigned_or_403($id);

        // Drivers for handover: scoped to the same agent if driver has an agent_id
        $driver_agent_id = $this->current_user['agent_id'] ?? NULL;

        $this->render('driver/package_view', array(
            'package'    => $package,
            'history'    => $this->Tracking_model->get_package_history($id),
            'handovers'  => $this->Handover_model->get_package_handovers($id),
            'drivers'    => $this->User_model->get_drivers($driver_agent_id),
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => (string)($package['tracking_number'] ?? ''),
        ));
    }

    // ── Update Status ─────────────────────────────────────────
    public function update_status_post($id)
    {
        $package = $this->_get_assigned_or_403($id);

        $allowed = array('picked_up', 'out_for_delivery', 'delivered', 'arrived_at_branch');
        $status  = $this->input->post('status', TRUE);
        $notes   = $this->input->post('notes',  TRUE);

        if ( ! in_array($status, $allowed)) {
            $this->session->set_flashdata('error', 'Invalid status.');
            redirect('driver/package/' . $id);
            return;
        }

        $this->Package_model->update_status(
            $id, $status, $this->logged_id,
            $this->current_user['branch_id'], $notes
        );

        if ($status === 'out_for_delivery') {
            $msg = "KOTAXI: {$package['tracking_number']} is out for delivery. Expect delivery soon!";
            $this->send_sms_notification($id, $package['receiver_phone'], $msg);
        } elseif ($status === 'delivered') {
            $msg = "KOTAXI: {$package['tracking_number']} delivered. Thank you for choosing KOTAXI!";
            $this->send_sms_notification($id, $package['receiver_phone'], $msg);
        }

        $this->session->set_flashdata('success', 'Status updated.');
        redirect('driver/dashboard');
    }

    // ── Handover ──────────────────────────────────────────────
    public function handover($id)
    {
        $package         = $this->_get_assigned_or_403($id);
        $driver_agent_id = $this->current_user['agent_id'] ?? NULL;

        $this->render('driver/handover', array(
            'package'    => $package,
            'drivers'    => $this->User_model->get_drivers($driver_agent_id),
            'branches'   => $this->Branch_model->get_all(),
            'page_title' => 'Handover Package',
        ));
    }

    public function handover_post($id)
    {
        $package = $this->_get_assigned_or_403($id);

        $type      = $this->input->post('handover_type', TRUE);
        $to_driver = (int)$this->input->post('to_driver_id');
        $to_branch = (int)$this->input->post('to_branch_id');
        $notes     = $this->input->post('notes', TRUE);

        if ( ! in_array($type, array('driver_to_driver', 'driver_to_branch'))) {
            $this->session->set_flashdata('error', 'Invalid handover type.');
            redirect('driver/handover/' . $id);
            return;
        }

        // Get package agent_id to propagate into handover record
        $pkg_agent_id = $package['agent_id'] ?? NULL;

        $handover_data = array(
            'package_id'     => $id,
            'agent_id'       => $pkg_agent_id,
            'from_driver_id' => $this->logged_id,
            'handover_type'  => $type,
            'notes'          => $notes,
        );

        if ($type === 'driver_to_driver' && $to_driver) {
            $handover_data['to_driver_id'] = $to_driver;
            $this->Package_model->assign_driver($id, $to_driver, $this->logged_id);
            $th_status = 'in_transit';
            $th_notes  = 'Handed over to another driver.';
        } elseif ($type === 'driver_to_branch' && $to_branch) {
            $handover_data['to_branch_id'] = $to_branch;
            $this->Package_model->handover_to_branch($id, $to_branch);
            $th_status = 'arrived_at_branch';
            $th_notes  = 'Handed over to branch.';
        } else {
            $this->session->set_flashdata('error', 'Select a valid driver or branch.');
            redirect('driver/handover/' . $id);
            return;
        }

        $this->Handover_model->create($handover_data);

        $this->Tracking_model->add_history(array(
            'package_id' => $id,
            'agent_id'   => $pkg_agent_id,
            'updated_by' => $this->logged_id,
            'branch_id'  => $to_branch ?: NULL,
            'status'     => $th_status,
            'notes'      => $th_notes,
        ));

        $this->session->set_flashdata('success', 'Package handed over successfully.');
        redirect('driver/dashboard');
    }

    // ── Private helpers ───────────────────────────────────────

    private function _get_assigned_or_403($id)
    {
        $package = $this->Package_model->get_by_id($id);
        if ( ! $package
            || (int)$package['assigned_driver_id'] !== (int)$this->logged_id) {
            show_error('Access Denied — Package not assigned to you.', 403);
            exit;
        }
        return $package;
    }
}
