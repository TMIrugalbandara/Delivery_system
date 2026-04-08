<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tracking_model extends CI_Model
{
    protected $table = 'tracking_history';

    /** Insert a tracking history row. Expects agent_id in $data. */
    public function add_history($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function get_package_history($package_id)
    {
        $this->db->select('th.*, u.full_name AS updated_by_name, b.name AS branch_name');
        $this->db->from($this->table . ' th');
        $this->db->join('users u',    'u.id = th.updated_by', 'left');
        $this->db->join('branches b', 'b.id = th.branch_id',  'left');
        $this->db->where('th.package_id', $package_id);
        $this->db->order_by('th.created_at', 'ASC');
        return $this->db->get()->result_array();
    }

    /**
     * Get history filtered by agent_id (for agent-scoped reporting).
     */
    public function get_all($agent_id = NULL, $limit = 100, $offset = 0)
    {
        $this->db->select('th.*, u.full_name AS updated_by_name, b.name AS branch_name, p.tracking_number');
        $this->db->from($this->table . ' th');
        $this->db->join('users u',    'u.id = th.updated_by',  'left');
        $this->db->join('branches b', 'b.id = th.branch_id',   'left');
        $this->db->join('packages p', 'p.id = th.package_id',  'left');
        if ($agent_id !== NULL) {
            $this->db->where('th.agent_id', $agent_id);
        }
        $this->db->order_by('th.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }

    public function get_status_label($status)
    {
        $labels = array(
            'pending'            => 'Package Registered',
            'assigned_to_driver' => 'Assigned to Driver',
            'picked_up'          => 'Picked Up',
            'arrived_at_branch'  => 'Arrived at Branch',
            'in_transit'         => 'In Transit',
            'out_for_delivery'   => 'Out for Delivery',
            'delivered'          => 'Delivered',
            'returned'           => 'Returned',
            'cancelled'          => 'Cancelled',
        );
        return isset($labels[$status]) ? $labels[$status] : ucwords(str_replace('_', ' ', $status));
    }
}
