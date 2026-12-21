<?php
namespace Model\Admin\API;

register_namespace(__NAMESPACE__);
/**
* Scoped `api_admin` model for `a_company` table
*
* @version 1.0.0
*
* @package Model\Admin\API
* @since 1.0.0
*/
class A_Company_Model extends \Model\A_Company_Concern
{

    public function __construct()
    {
        parent::__construct();
    }

    private function filter_keyword($keyword = '')
    {
        if (strlen($keyword) > 0) {
            $this->db->where_as("$this->tbl_as.nama", $keyword, "OR", "%like%", 1, 0);
            $this->db->where_as("$this->tbl_as.kode", $keyword, "OR", "%like%", 0, 0);
            $this->db->where_as("$this->tbl_as.telp", $keyword, "OR", "%like%", 0, 0);
            $this->db->where_as("$this->tbl_as.kabkota", $keyword, "OR", "%like%", 0, 0);
            $this->db->where_as("$this->tbl_as.provinsi", $keyword, "OR", "%like%", 0, 1);
        }
    }

    public function getAll($page = 0, $pagesize = 10, $sortCol = "id", $sortDir = "ASC", $keyword = '')
    {
        $this->db->flushQuery();
        $this->db->select_as("$this->tbl_as.id", "id", 0);
        $this->db->select_as("$this->tbl_as.utype", "utype", 0);
        $this->db->select_as("$this->tbl_as.kode", "kode", 0);
        $this->db->select_as("$this->tbl_as.nama", "nama", 0);
        $this->db->select_as("CONCAT($this->tbl_as.provinsi,' - ',kabkota)", "Alamat", 0);
        $this->db->select_as("$this->tbl_as.telp", "telp", 0);
        $this->db->select_as("$this->tbl_as.is_active", "is_active", 0);
        $this->db->select_as("$this->tbl_as.is_deleted", "is_deleted", 0);
        $this->db->from($this->tbl, $this->tbl_as);
        $this->filter_keyword($keyword);

        $this->db->order_by($sortCol, $sortDir)->limit($page, $pagesize);
        return $this->db->get("object", 0);
    }

    public function countAll($keyword = '')
    {
        $this->db->flushQuery();
        $this->db->select_as("COUNT($this->tbl_as.id)", "jumlah", 0);
        $this->db->from($this->tbl, $this->tbl_as);
        $this->filter_keyword($keyword);

        $d = $this->db->get_first("object", 0);
        if (isset($d->jumlah)) return $d->jumlah;
        return 0;
    }

    public function getById($id)
    {
        $this->db->where("id", $id);
        return $this->db->get_first();
    }
  }
