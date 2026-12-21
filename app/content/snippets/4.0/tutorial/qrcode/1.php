<?php
/**
* Main Controller Class for Company Master Data
*   on PoV Admin
*
* Mostly for this controller will resulting HTTP Body Content in HTML format
*
* @version 1.0.0
*
* @package Controller\Admin\Company\MasterData
* @since 1.0.0
*/
class MasterData extends JI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->setTheme('admin');
        $this->lib("seme_purifier");
        $this->load("a_company_concern");
        $this->load("admin/a_company_model", 'acm');
        $this->current_parent = 'company';
        $this->current_page = 'company_masterdata';
    }
    public function index()
    {
        $data = $this->__init();
        if(!$this->admin_login) {
            redir(base_url_admin('login'));
            die();
        }

        $this->setTitle('Company: Master Data '.$this->config_semevar("admin_site_suffix"));

        $this->putThemeContent("company/masterdata/home_modal", $data);
        $this->putThemeContent("company/masterdata/home", $data);
        $this->putJsContent("company/masterdata/home_bottom", $data);
        $this->loadLayout('col-2-left', $data);

        $this->render();
    }
  }
