<?php
Class EmailRegister extends \SENE_Controller{
  public function __construct(){
    parent::__construct();
    $this->lib('seme_email');
  }
  public function index(){
    $replacer = array();
    $replacer['site_name'] = 'Example Website';
    $replacer['full_name'] = 'Agus Setiawan';
    $replacer['dashboard_link'] = base_url('dashboard/');

    $this->seme_email->flush();
    $this->seme_email->replyto('Support Example Website', 'support@cenah.co.id');
    $this->seme_email->from('noreply@example.com', 'Adry from Example Website');
    $this->seme_email->subject('Registration Successful');
    $this->seme_email->to('agus.setiawan@example.com', 'Agus Setiawan');
    $this->seme_email->template('account_register');
    $this->seme_email->replacer($replacer);
    $this->seme_email->send();

    // opsinal untuk melihat log dari proses kirim email ini
    dd($this->seme_email->getLog());
  }
}
