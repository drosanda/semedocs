<?php
namespace Model;

register_namespace(__NAMESPACE__);
/**
 * Define all general method(s) and constant(s) for a_pengguna table,
 *   can be inherited a Concern class also can be reffered as class constants
 *
 * @version 1.0.0
 *
 * @package Model\Concern
 * @since 1.0.0
 */
class A_Company_Concern extends \JI_Model
{
    public $table = 'a_company';
    public $table_alias = 'ac';

    public function __construct()
    {
        parent::__construct();
        $this->db->from($this->table, $this->table_alias);
    }

    protected function filter_utype($utype='')
    {
        if (strlen($utype)) {
            $this->db->where_as("$this->table_alias.utype",  $this->db->esc($utype));
        }

        return $this;
    }

    protected function filter_is_active($is_active='')
    {
        if (strlen($is_active)) {
            $this->db->where_as("$this->table_alias.is_active", $this->db->esc($is_active));
        }

        return $this;
    }

    protected function filter_keyword($keyword='')
    {
        if (strlen($keyword) > 2) {
            $this->db
                ->where_as("$this->table_alias.kode", $keyword, 'OR', '%like%', 1, 0)
                ->where_as("$this->table_alias.nama", $keyword, 'OR', '%like%', 0, 0)
                ->where_as("$this->table_alias.telp", $keyword, 'and', '%like%', 0, 1);
        }

        return $this;
    }
}
