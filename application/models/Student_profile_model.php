<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_profile_model extends CI_Model
{
    protected $table = 'student_profiles';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function getByUserId($user_id)
    {
        return $this->db->where('user_id', $user_id)->get($this->table)->row();
    }

    public function createForUser($user_id, $data = array())
    {
        $data['user_id'] = $user_id;
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function saveForUser($user_id, $data)
    {
        if ($this->getByUserId($user_id)) {
            $this->db->where('user_id', $user_id)->update($this->table, $data);
            return $this->db->affected_rows();
        }

        return $this->createForUser($user_id, $data);
    }
}
