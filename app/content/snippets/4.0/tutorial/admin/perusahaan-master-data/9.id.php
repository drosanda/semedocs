<?php
/**
* Main Controller Class for Perusahaan Master Data
*   on PoV Admin
*
* Mostly for this controller will resulting HTTP Body Content in HTML format
*
* @version 1.0.0
*
* @package Controller\Admin\Perusahaan
* @since 1.0.0
*/
class MasterData extends JI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->setTheme('admin');
        $this->load("a_company_concern");
        $this->load("admin/a_company_model", 'acm');
        $this->lib("seme_purifier");
        $this->current_parent = 'perusahaan';
        $this->current_page = 'perusahaan_masterdata';
    }
    public function index()
    {
        $data = $this->__init();
        if(!$this->admin_login) {
            redir(base_url_admin('login'));
            die();
        }

        $this->setTitle('Perusahaan: Master Data '.$this->config_semevar("admin_site_suffix"));

        $this->putThemeContent("perusahaan/masterdata/home_modal", $data);
        $this->putThemeContent("perusahaan/masterdata/home", $data);
        $this->putJsContent("perusahaan/masterdata/home_bottom", $data);
        $this->loadLayout('col-2-left', $data);

        $this->render();
    }

    public function baru()
    {
        $data = $this->__init();
        if(!$this->admin_login) {
            redir(base_url_admin('login'));
            die();
        }

        $this->setTitle('Perusahaan: Master Data: Baru '.$this->config_semevar("admin_site_suffix"));

        $this->putThemeContent("perusahaan/masterdata/baru_modal", $data);
        $this->putThemeContent("perusahaan/masterdata/baru", $data);
        $this->putJsContent("perusahaan/masterdata/baru_bottom", $data);
        $this->loadLayout('col-2-left', $data);

        $this->render();
    }

    public function edit($id)
    {
        $data = $this->__init();
        if (!$this->admin_login) {
            redir(base_url_admin('login'));
            die();
        }

        $acm = $this->acm->id(intval($id));
        if(!isset($acm->id)) {
            redir(base_url_admin('perusahaan/masterdata/'));
            die();
        }

        $data['acm'] = $acm;

        $this->setTitle('Perusahaan: Master Data: Edit #'.$acm->id.' '.$this->config_semevar("admin_site_suffix"));

        $this->putThemeContent("perusahaan/masterdata/edit_modal", $data);
        $this->putThemeContent("perusahaan/masterdata/edit", $data);
        $this->putJsContent("perusahaan/masterdata/edit_bottom", $data);
        $this->loadLayout('col-2-left', $data);

        $this->render();
    }

    public function detail($id)
    {
        $data = $this->__init();
        if (!$this->admin_login) {
            redir(base_url_admin('login'));
            die();
        }
        $id = (int) $id;
    
        $acm = $this->acm->id(intval($id));
        if(!isset($acm->id)) {
            redir(base_url_admin('perusahaan/masterdata/'));
            die();
        }
    
        $data['acm'] = $acm;
        
    $this->setTitle('Perusahaan: Master Data: Detail #'.$acm->id.' '.$this->config_semevar("admin_site_suffix"));
        
    $this->putThemeContent("perusahaan/masterdata/detail", $data);
        $this->putJsContent("perusahaan/masterdata/detail_bottom", $data);
        $this->loadLayout('col-2-left', $data);

        $this->render();
    }
}
