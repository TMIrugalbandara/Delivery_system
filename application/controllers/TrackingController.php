<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * TrackingController
 * Public package tracking — no auth required.
 */
class TrackingController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('package_model','Tracking_model'));
        $this->load->helper('url');
    }

    public function index()
    {
        $tracking_number = $this->input->get('t', TRUE);
        $this->load->view('customer/track', array(
            'tracking_number' => $tracking_number,
            'package'         => NULL,
            'history'         => array(),
            'error'           => NULL,
        ));
    }

    public function track($tracking_number = '')
    {
        $tracking_number = strtoupper(trim($tracking_number));
        $package  = NULL;
        $history  = array();
        $error    = NULL;

        if ($tracking_number) {
            $package = $this->package_model->get_by_tracking($tracking_number);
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
