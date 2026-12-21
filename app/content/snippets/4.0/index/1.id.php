<?php
class Product extends \SENE_Controller
{
  public $user_login=0;

  public function __construct()
  {
    parent::__construct();
    $session = $this->getKey();
    if(isset($session->user->id)) $this->user_login = 1;

    $this->load('front/c_product_model','cpm');
  }

  public function index()
  {
    $data = array();
    $page = (int) $this->input->post('page');
    $pagesize = (int) $this->input->post('pagesize');
    $data['cpm'] = $this->cpm->get($page,$pagesize);

    $this->loadCss($this->cdn_url('skin/front/css/datatables.min.css'));
    $this->putJsFooter($this->cdn_url('skin/front/js/datatables.min.js'));

    $this->setTitle('Catalog Product'.$this->config->semevar->site_suffix);

    $this->putThemeContent('produk/home',$data);
    $this->putThemeContent('produk/home_modal',$data);
    $this->putJsReady('produk/home_bottom',$data);
    $this->loadLayout('col',$data);
    $this->render();
  }
}
