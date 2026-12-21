<?php
class A_ApiKey_Model extends SENE_Model
{
    public $table = 'a_apikey';
    public $table_alias = 'ak';

    public function __construct()
    {
        parent::__construct();
        $this->db->from($this->table, $this->table_alias);
    }
    public function set($di)
    {
        return $this->db->insert($this->table,$di);
    }
    public function update($id,$du)
    {
        $this->db->where('id',$id);
        return $this->db->update($this->table,$du);
    }
    public function del($id,$du)
    {
        $this->db->where('id',$id);
        return $this->db->delete($this->table);
    }
    public function get()
    {
        return $this->db->get();
    }
    public function getById($id)
    {
        $this->db->where('id',$id);
        return $this->db->get_first();
    }
}
