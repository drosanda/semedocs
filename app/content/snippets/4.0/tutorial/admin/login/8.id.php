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
class A_Pengguna_Concern extends \JI_Model
{
    public $table = 'a_pengguna';
    public $table_alias = 'ap';

    public function __construct()
    {
        parent::__construct();
        $this->db->from($this->table, $this->table_alias);
    }

    public function username($username)
    {
        return $this->db
            ->from($this->table, $this->table_alias)
            ->where("$this->table_alias.username", $username, 'AND', 'LIKE')
            ->get_first('object', 0);
    }
}
