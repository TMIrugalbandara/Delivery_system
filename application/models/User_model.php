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

    public function get_all($role = NULL)
    {
        if ($role) $this->db->where('role', $role);
        $this->db->order_by('full_name', 'ASC');
        return $this->db->get($this->table)->result_array();
    }

    public function get_drivers()
    {
        return $this->get_all('driver');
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
}
