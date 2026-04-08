<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Package_model extends CI_Model
{
    protected $table = 'packages';

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('sms');
    }

    // ── Create ────────────────────────────────────────────────

    public function create($data)
    {
        $data['tracking_number'] = generate_tracking_number();
        while ($this->get_by_tracking($data['tracking_number'])) {
            $data['tracking_number'] = generate_tracking_number();
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $this->db->insert($this->table, $data);
        $id = $this->db->insert_id();

        if ($id) {
            $this->load->model('Tracking_model');
            $this->Tracking_model->add_history(array(
                'package_id' => $id,
                'agent_id'   => isset($data['agent_id'])       ? $data['agent_id']       : NULL,
                'updated_by' => isset($data['created_by'])     ? $data['created_by']     : NULL,
                'branch_id'  => isset($data['origin_branch_id'])? $data['origin_branch_id']: NULL,
                'status'     => 'pending',
                'notes'      => 'Package created and registered.',
            ));
        }

        return $id ? $data['tracking_number'] : FALSE;
    }

    // ── Read ──────────────────────────────────────────────────

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->row_array();
    }

    public function get_by_tracking($tracking_number)
    {
        return $this->db->get_where($this->table,
            array('tracking_number' => $tracking_number))->row_array();
    }

    /**
     * List packages with optional filters.
     * Pass agent_id in $filters to scope results to one agent.
     * Admin/super_admin do NOT pass agent_id → see all.
     */
    public function get_all($filters = array(), $limit = 50, $offset = 0)
    {
        $this->db->select('p.*, b1.name AS origin_branch, b2.name AS current_branch,
                           u.full_name AS driver_name');
        $this->db->from('packages p');
        $this->db->join('branches b1', 'b1.id = p.origin_branch_id',   'left');
        $this->db->join('branches b2', 'b2.id = p.current_branch_id',  'left');
        $this->db->join('users u',     'u.id  = p.assigned_driver_id', 'left');

        // Agent scope — only their packages
        if ( ! empty($filters['agent_id'])) {
            $this->db->where('p.agent_id', $filters['agent_id']);
        }
        if ( ! empty($filters['status'])) {
            $this->db->where('p.status', $filters['status']);
        }
        if ( ! empty($filters['branch_id'])) {
            $this->db->where('p.current_branch_id', $filters['branch_id']);
        }
        if ( ! empty($filters['driver_id'])) {
            $this->db->where('p.assigned_driver_id', $filters['driver_id']);
        }
        if ( ! empty($filters['search'])) {
            $s = $this->db->escape_like_str($filters['search']);
            $this->db->group_start();
            $this->db->like('p.tracking_number', $s);
            $this->db->or_like('p.sender_name',   $s);
            $this->db->or_like('p.receiver_name', $s);
            $this->db->or_like('p.receiver_phone', $s);
            $this->db->group_end();
        }

        $this->db->order_by('p.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }

    public function count_all($filters = array())
    {
        $this->db->from($this->table . ' p');
        if ( ! empty($filters['agent_id']))   $this->db->where('p.agent_id',          $filters['agent_id']);
        if ( ! empty($filters['status']))     $this->db->where('p.status',             $filters['status']);
        if ( ! empty($filters['branch_id'])) $this->db->where('p.current_branch_id', $filters['branch_id']);
        if ( ! empty($filters['driver_id'])) $this->db->where('p.assigned_driver_id',$filters['driver_id']);
        return $this->db->count_all_results();
    }

    public function get_driver_packages($driver_id)
    {
        $this->db->where('assigned_driver_id', $driver_id);
        $this->db->where_not_in('status', array('delivered','returned','cancelled'));
        $this->db->order_by('updated_at', 'DESC');
        return $this->db->get($this->table)->result_array();
    }

    // ── Update ────────────────────────────────────────────────

    public function update_status($id, $status, $updated_by = NULL, $branch_id = NULL, $notes = '')
    {
        $update = array(
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        );
        if ($status === 'delivered') {
            $update['delivered_at'] = date('Y-m-d H:i:s');
        }
        if ($branch_id) {
            $update['current_branch_id'] = $branch_id;
        }

        $this->db->where('id', $id);
        $this->db->update($this->table, $update);

        // Get agent_id from package to propagate into history
        $pkg = $this->get_by_id($id);

        $this->load->model('Tracking_model');
        $this->Tracking_model->add_history(array(
            'package_id' => $id,
            'agent_id'   => isset($pkg['agent_id']) ? $pkg['agent_id'] : NULL,
            'updated_by' => $updated_by,
            'branch_id'  => $branch_id,
            'status'     => $status,
            'notes'      => $notes ?: 'Status updated to ' . strtoupper(str_replace('_', ' ', $status)),
        ));

        return TRUE;
    }

    public function assign_driver($package_id, $driver_id, $updated_by = NULL)
    {
        $this->db->where('id', $package_id);
        $this->db->update($this->table, array(
            'assigned_driver_id' => $driver_id,
            'status'             => 'assigned_to_driver',
            'updated_at'         => date('Y-m-d H:i:s'),
        ));

        $pkg = $this->get_by_id($package_id);

        $this->load->model('Tracking_model');
        $this->Tracking_model->add_history(array(
            'package_id' => $package_id,
            'agent_id'   => isset($pkg['agent_id']) ? $pkg['agent_id'] : NULL,
            'updated_by' => $updated_by,
            'status'     => 'assigned_to_driver',
            'notes'      => 'Driver assigned.',
        ));

        return TRUE;
    }

    public function handover_to_branch($package_id, $branch_id)
    {
        $this->db->where('id', $package_id);
        return $this->db->update($this->table, array(
            'current_branch_id'  => $branch_id,
            'assigned_driver_id' => NULL,
            'status'             => 'arrived_at_branch',
            'updated_at'         => date('Y-m-d H:i:s'),
        ));
    }

    // ── Stats (agent-scoped) ──────────────────────────────────

    public function get_stats_by_status($agent_id = NULL)
    {
        $this->db->select('status, COUNT(*) AS total');
        if ($agent_id !== NULL) {
            $this->db->where('agent_id', $agent_id);
        }
        $this->db->group_by('status');
        return $this->db->get($this->table)->result_array();
    }

    public function get_daily_counts($days = 30, $agent_id = NULL)
    {
        $this->db->select("DATE(created_at) AS date, COUNT(*) AS total");
        $this->db->where("created_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY)");
        if ($agent_id !== NULL) {
            $this->db->where('agent_id', $agent_id);
        }
        $this->db->group_by('DATE(created_at)');
        $this->db->order_by('date', 'ASC');
        return $this->db->get($this->table)->result_array();
    }
}
