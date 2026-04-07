<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sms_log_model extends CI_Model
{
    protected $table = 'sms_logs';

    public function log($package_id, $phone, $message, $status, $response = NULL)
    {
        $data = array(
            'package_id' => $package_id,
            'phone'      => $phone,
            'message'    => $message,
            'status'     => $status,
            'response'   => $response,
            'sent_at'    => ($status === 'sent') ? date('Y-m-d H:i:s') : NULL,
            'created_at' => date('Y-m-d H:i:s'),
        );
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function get_all($limit = 100, $offset = 0)
    {
        $this->db->select('sl.*, p.tracking_number');
        $this->db->from($this->table . ' sl');
        $this->db->join('packages p', 'p.id = sl.package_id', 'left');
        $this->db->order_by('sl.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }
}
