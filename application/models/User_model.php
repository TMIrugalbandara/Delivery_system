<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    protected $table = 'users';

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->row_array();
    }

    public function get_by_email($email)
    {
        return $this->db->get_where($this->table, array('email' => $email))->row_array();
    }

    /**
     * Get all users, optionally filtered by role and/or agent_id.
     * Agents only see their own drivers (agent_id = their ID).
     */
    public function get_all($role = NULL, $agent_id = NULL)
    {
        if ($role)            $this->db->where('role', $role);
        if ($agent_id !== NULL) $this->db->where('agent_id', $agent_id);
        $this->db->order_by('full_name', 'ASC');
        return $this->db->get($this->table)->result_array();
    }

    /**
     * Get drivers. If agent_id provided, only that agent's drivers.
     * Admin/super_admin pass NULL → all drivers.
     */
    public function get_drivers($agent_id = NULL)
    {
        $this->db->where('role', 'driver');
        if ($agent_id !== NULL) {
            $this->db->where('agent_id', $agent_id);
        }
        $this->db->order_by('full_name', 'ASC');
        return $this->db->get($this->table)->result_array();
    }

    public function create($data)
    {
        $data['password']   = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function verify_password($plain, $hash)
    {
        return password_verify($plain, $hash);
    }

    public function update($id, $data)
    {
        if ( ! empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /** Verify a driver belongs to a specific agent (ownership check). */
    public function driver_belongs_to_agent($driver_id, $agent_id)
    {
        return (bool) $this->db->get_where($this->table, array(
            'id'       => $driver_id,
            'role'     => 'driver',
            'agent_id' => $agent_id,
        ))->row_array();
    }
}
