<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Handover_model extends CI_Model
{
    protected $table = 'driver_handover';

    public function create($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function get_package_handovers($package_id)
    {
        $this->db->select('dh.*, 
            ud1.full_name AS from_driver_name, 
            ud2.full_name AS to_driver_name,
            b1.name AS from_branch_name,
            b2.name AS to_branch_name');
        $this->db->from($this->table . ' dh');
        $this->db->join('users ud1',    'ud1.id = dh.from_driver_id', 'left');
        $this->db->join('users ud2',    'ud2.id = dh.to_driver_id',   'left');
        $this->db->join('branches b1',  'b1.id  = dh.from_branch_id', 'left');
        $this->db->join('branches b2',  'b2.id  = dh.to_branch_id',   'left');
        $this->db->where('dh.package_id', $package_id);
        $this->db->order_by('dh.created_at', 'ASC');
        return $this->db->get()->result_array();
    }
}
