<?php
/**
* Model untuk table d_kirim_model
*
* @version 1.0.0
*
* @package Model\D_Kirim
* @since 1.0.0
*/
class D_Kirim_Model extends SENE_Model
{
    public $table = 'd_kirim';
    public $table_alias = 'dk';
    public $table2 = 'b_driver';
    public $table2_alias = 'bd';
    public $table3 = 'c_departure';
    public $table3_alias = 'cr';
    public $table4 = 'c_arrival';
    public $table4_alias = 'ca';
    public $table5 = 'c_muatan';
    public $table5_alias = 'cm';
    public $table6 = 'd_pengiriman';
    public $table6_alias = 'dp';
    public $table7 = 'a_vehicle';
    public $table7_alias = 'av';

    public function __construct()
    {
        parent::__construct();
        $this->db->from($this->table, $this->table_alias);
    }

    public function id($id)
    {
        $this->db->where_as("$this->table_alias.id", $this->db->esc($id));
        return $this->db->get_first();
    }

    public function get()
    {
        return $this->db->get();
    }

    public function getKirimXls($start_date = '', $end_date = '')
    {
        $this->db->flushQuery();
        $this->db->select_as("$this->table_alias.id", "id", 0);
        $this->db->select_as("$this->table_alias.cdate", "cdate", 0);
        $this->db->select_as("$this->table2_alias.nama", "driver", 0);
        $this->db->select_as("$this->table7_alias.merk", "merk", 0);
        $this->db->select_as("$this->table7_alias.no_pol", "no_pol", 0);
        $this->db->select_as("$this->table7_alias.nama", "kendaraan", 0);
        $this->db->select_as("$this->table6_alias.kode", "SKU", 0);
        $this->db->select_as("$this->table5_alias.jumlah_muatan", "jumlah_muatan", 0);
        $this->db->select_as("$this->table5_alias.berat", "berat", 0);
        $this->db->select_as("$this->table3_alias.jam_keluar", "jam_keluar", 0);
        $this->db->select_as("$this->table4_alias.jam_masuk", "jam_masuk", 0);
        $this->db->select_as("$this->table6_alias.tujuan", "tujuan", 0);
        $this->db->select_as("$this->table6_alias.kabkota", "KabKota", 0);
        $this->db->select_as("$this->table_alias.is_active", "is_active", 0);
        $this->db->from($this->table, $this->table_alias);
        $this->db->join($this->table2, $this->table2_alias, 'id', $this->table_alias, 'b_driver_id', '');
        $this->db->join($this->table3, $this->table3_alias, 'id', $this->table_alias, 'c_departure_id', '');
        $this->db->join($this->table4, $this->table4_alias, 'id', $this->table_alias, 'c_arrival_id', '');
        $this->db->join($this->table5, $this->table5_alias, 'id', $this->table_alias, 'c_muatan_id', '');
        $this->db->join($this->table6, $this->table6_alias, 'id', $this->table_alias, 'd_pengiriman_id', '');
        $this->db->join($this->table7, $this->table7_alias, 'id', $this->table_alias, 'a_vehicle_id', '');

        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where_as("$this->table_alias.cdate", '"' . $start_date . ' 00:00:00"', 'AND', '>=');
            $this->db->where_as("$this->table_alias.cdate", '"' . $end_date . ' 23:59:59"', 'AND', '<=');
        } elseif (!empty($start_date)) {
            $this->db->where_as("$this->table_alias.cdate", '"' . $start_date . ' 00:00:00"', 'AND', '>=');
        } elseif (!empty($end_date)) {
            $this->db->where_as("$this->table_alias.cdate", '"' . $end_date . ' 23:59:59"', 'AND', '<=');
        }

        return $this->db->get("object", 0);
    }
}
