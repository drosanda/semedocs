<?php
/**
* Main Controller Class for Perusahaan Master Data
*   on PoV API Admin
*
* Mostly for this controller will resulting HTTP Body Content in HTML format
*
* @version 1.0.0
*
* @package Controller\Admin\API\Perusahaan
* @since 1.0.0
*/
class MasterData extends \JI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->lib("seme_purifier");
        $this->load("a_company_concern");
        $this->load("api_admin/a_company_model", 'acm');
    }

    /**
     * Mapping the column number from datatable request into column name
     *
     * @param  int     $column_number
     * 
     * @return string  Full qualified column name with table prefix
     */
    private function sorting_column($column_number)
    {
        // define all table aliases here
        $table_alias = $this->acm->table_alias;

        // translate number column from datatable request to
        //   column name
        switch ($column_number) {
            case 0:
                $sorting_column = "$table_alias.id";
                break;
            case 1:
                $sorting_column = "$table_alias.utype";
                break;
            case 2:
                $sorting_column = "$table_alias.kode";
                break;
            case 3:
                $sorting_column = "$table_alias.nama";
                break;
            case 4:
                $sorting_column = "concat($table_alias.kabkota, ' ', $table_alias.provinsi)";
                break;
            case 5:
                $sorting_column = "$table_alias.telp";
                break;
            case 6:
                $sorting_column = "$table_alias.is_active";
                break;
            default:
                $sorting_column = "$table_alias.id";
        }

        return $sorting_column;
    }

    public function index()
    {
        $init_data = $this->__init();
        $this->__protect_api();
        
        $request = $this->__datatable_request();
        $utype = $this->input->post("utype", '');
        $is_active = $this->input->post("is_active", '');
        
        $this->status = 200;
        $this->message = 'Berhasil';
        $result_data = $this->acm->data($request->pagination->page, $request->pagination->size, $this->sorting_column($request->sorting->column), $request->sorting->direction, $request->filter->keyword, $utype, $is_active);
        $result_count = $this->acm->count($request->filter->keyword, $utype, $is_active);

        foreach($result_data as &$gd){
            if (isset($gd->nama)) {
                $gd->nama = htmlentities(rtrim($gd->nama, ' - '));
            }
            if (isset($gd->utype)) {
                $gd->utype = ucfirst($gd->utype);
            }
            if (isset($gd->alamat)) {
                $gd->alamat = htmlentities(ltrim($gd->alamat, ', '));
            }
            if (isset($gd->is_active)) {
                if (!empty($gd->is_active)) {
                    $gd->is_active = '<label class="label label-success">Aktif</label>';
                }else{
                    $gd->is_active = '<label class="label label-default">Tidak Aktif</label>';
                }
            }
        }

        $this->__json__datatable($result_data, $result_count);
    }

    private function validate_input()
    {
        $data_to_insert = $_POST;

        foreach ($data_to_insert as &$di){
            $di = trim(strip_tags($di));
        }

        if (!isset($data_to_insert['nama'])) {
            $this->response_missing_required_parameter();
        }

        return $data_to_insert;
    }
    
    public function baru()
    {
        $init_data = $this->__init();
        $this->__protect_api();
        
        $this->acm->trans_start();
        $res = $this->acm->set($this->validate_input());
        if ($res) {
            $this->acm->trans_commit();
            $this->status = 200;
            $this->message = 'Data baru berhasil ditambahkan';

        }else{
            $this->status = 901;
            $this->message = 'Tidak dapat menyimpan data ke database';
            $this->acm->trans_rollback();
        }
        $this->acm->trans_end();

        $this->__json_out(array());
    }

    public function detail($id)
    {
        $init_data = $this->__init();
        $this->__protect_api();

        $data = $this->acm->id($this->validate_id($id));
        if (!isset($data->id)) {
            $this->response_no_data();
        }
        
        $this->status = 200;
        $this->message = 'Berhasil';
        $this->__json_out($data);
    }

    public function edit($id)
    {
        $init_data = $this->__init();
        $this->__protect_api();

        $acm = $this->acm->id($this->validate_id($id));
        if (!isset($acm->id)) {
            $this->response_no_data();
        }

        $res = $this->acm->update($id, $this->validate_input());
        if ($res) {
            $this->status = 200;
            $this->message = 'Success';
        }else{
            $this->status = 901;
            $this->message = 'Tidak dapat merubah data ke database';
        }
        $this->__json_out(array());
    }

    public function hapus($id)
    {
        $init_data = $this->__init();
        $this->__protect_api();

        $acm = $this->acm->id($this->validate_id($id));
        if (!isset($acm->id)) {
            $this->response_no_data();
        }
        
        $res = $this->acm->del($id);
        if ($res) {
            $this->status = 200;
            $this->message = 'Berhasil';
        }else{
            $this->status = 902;
            $this->message = 'Tidak dapat menghapus data ke database';
        }
        $this->__json_out(array());
    }
    
}
