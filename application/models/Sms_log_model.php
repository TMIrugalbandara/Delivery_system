<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sms_log_model extends CI_Model
{
    protected $table = 'sms_logs';

    /**
     * @param int|null    $package_id
     * @param string      $phone
     * @param string      $message
     * @param string      $status    sent|failed|pending
     * @param string|null $response
     * @param int|null    $agent_id  Agent who owns this record
     */
    public function log($package_id, $phone, $message, $status, $response = NULL, $agent_id = NULL)
    {
        $this->db->insert($this->table, array(
            'package_id' => $package_id,
            'agent_id'   => $agent_id,
            'phone'      => $phone,
            'message'    => $message,
            'status'     => $status,
            'response'   => $response,
            'sent_at'    => ($status === 'sent') ? date('Y-m-d H:i:s') : NULL,
            'created_at' => date('Y-m-d H:i:s'),
        ));
        return $this->db->insert_id();
    }

    /**
     * Get SMS logs, scoped by agent_id when provided.
     */
    public function get_all($agent_id = NULL, $limit = 100, $offset = 0)
    {
        $this->db->select('sl.*, p.tracking_number');
        $this->db->from($this->table . ' sl');
        $this->db->join('packages p', 'p.id = sl.package_id', 'left');
        if ($agent_id !== NULL) {
            $this->db->where('sl.agent_id', $agent_id);
        }
        $this->db->order_by('sl.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }
}
