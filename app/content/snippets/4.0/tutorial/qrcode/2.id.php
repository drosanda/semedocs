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

    private function __genTokenMobile($company_id)
    {
        $company_id = (int) $company_id;
        $this->lib("conumtext");
        $token = $this->conumtext->genRand($type = "str", $min = 6, $max = 24);
        if ($company_id == 3) {
            $token = 'KMZDT';
        }
        if ($company_id == 2) {
            $token = 'KMZDR';
        }
        if ($company_id == 1) {
            $token = 'KMZDS';
        }
        if ($company_id == 24783) {
            $token = 'KMZDA';
        }
        return $token;
    }

    public function otorisasi($id)
    {
        $d = $this->__init();
        $data = new stdClass();
        if (!$this->admin_login) {
            $this->status = 400;
            $this->message = 'Harus login';
            header("HTTP/1.0 400 Harus login");
            $this->__json_out($data);
            die();
        }
        $id = (int) $id;
        if ($id <= 0) {
            $this->status = 1;
            $this->message = 'ID Perusahaan tidak valid';
            $this->__json_out($data);
            die();
        }
        $acm = $this->acm->getById($id);
        if (!isset($acm->id)) {
            $this->status = 2;
            $this->message = 'Data perusahaan tidak dapat ditemukan';
            $this->__json_out($data);
            die();
        }
        if (empty($acm->is_active)) {
            $this->status = 3;
            $this->message = 'Perusahaan sudah tidak aktif';
            $this->__json_out($data);
            die();
        }
        $du = array();
        $du['api_mobile_token'] = $this->__genTokenMobile($acm->id);
        $this->acm->update($acm->id, $du);
        $acm->api_mobile_token = $du['api_mobile_token'];

        $this->lib("seme_qrcode");
        $this->seme_qrcode->root(SEMEROOT);
        $this->seme_qrcode->media($this->company_img);
        $svgurl = $this->seme_qrcode->write($acm->api_mobile_token, $acm->api_mobile_token, "png");

        $data = $acm;
        $data->api_mobile_token_svg = base_url($svgurl);

        $this->status = 200;
        $this->message = 'Berhasil';
        $this->__json_out2($data);
    }
}
