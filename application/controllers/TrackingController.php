<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * TrackingController
 * Public package tracking — no auth required.
 *
 * Two entry points:
 *   GET /track?t=KOTAXI-XXXXXX-XXXX  (form submission)
 *   GET /track/KOTAXI-XXXXXX-XXXX    (direct URL / SMS link)
 */
class TrackingController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Package_model', 'Tracking_model'));
        $this->load->helper('url');
    }

    // ── GET /track  or  GET /track?t=XXXX ─────────────────────
    public function index()
    {
        // Read from query string ?t=
        $tracking_number = strtoupper(trim((string)($this->input->get('t', TRUE) ?? '')));

        $package = NULL;
        $history = array();
        $error   = NULL;

        if ($tracking_number !== '') {
            $package = $this->Package_model->get_by_tracking($tracking_number);
            if ($package) {
                $history = $this->Tracking_model->get_package_history($package['id']);
            } else {
                $error = 'Tracking number not found. Please check and try again.';
            }
        }

        $this->load->view('customer/track', array(
            'tracking_number' => $tracking_number,
            'package'         => $package,
            'history'         => $history,
            'error'           => $error,
        ));
    }

    // ── GET /track/KOTAXI-XXXXXX-XXXX  (SMS links, direct URL) ──
    public function track($tracking_number = '')
    {
        $tracking_number = strtoupper(trim((string)($tracking_number ?? '')));

        $package = NULL;
        $history = array();
        $error   = NULL;

        if ($tracking_number !== '') {
            $package = $this->Package_model->get_by_tracking($tracking_number);
            if ($package) {
                $history = $this->Tracking_model->get_package_history($package['id']);
            } else {
                $error = 'Tracking number not found. Please check and try again.';
            }
        }

        $this->load->view('customer/track', array(
            'tracking_number' => $tracking_number,
            'package'         => $package,
            'history'         => $history,
            'error'           => $error,
        ));
    }
}
