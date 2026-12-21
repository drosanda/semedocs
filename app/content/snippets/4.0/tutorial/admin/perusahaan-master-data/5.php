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

    private function filter($keyword='', $uytpe='', $is_active='')
    {
        $this
            ->filter_utype($uytpe)
            ->filter_is_active($is_active)
            ->filter_keyword($keyword);
        return $this;
    }

    public function count($keyword, $utype, $is_active)
    {
        $this->db->select_as("COUNT(1)", 'total');
        $this->db->from($this->table, $this->table_alias);
        $this->filter($keyword, $utype, $is_active);
        $result = $this->db->get_first();
        if (isset($result->total)) {
            return $result->total;
        } else {
            return 0;
        }
    }

    public function data($page, $pagesize, $sorting_column, $sorting_direction, $keyword, $utype, $is_active)
    {
        $this->db
            ->select_as("$this->table_alias.id", 'id')
            ->select_as("$this->table_alias.utype", 'utype')
            ->select_as("$this->table_alias.kode", 'kode')
            ->select_as("$this->table_alias.nama", 'nama')
            ->select_as("CONCAT($this->table_alias.kabkota, ' ', $this->table_alias.provinsi)", 'alamat')
            ->select_as("$this->table_alias.telp", 'telp')
            ->select_as("$this->table_alias.is_active", 'is_active')
            ->select_as("$this->table_alias.is_deleted", 'is_deleted');
        $this->db->from($this->table, $this->table_alias);
        $this->filter($keyword, $utype, $is_active);
        $this->db->order_by($sorting_column, $sorting_direction)->limit($page, $pagesize);

        return $this->db->get();
    }
}
