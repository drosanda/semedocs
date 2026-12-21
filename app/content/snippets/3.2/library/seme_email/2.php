Class Product extends SEME_Controller{
  public function __construct(){
    $this->lib('seme_log');
  }
  public function index(){
    $replacer = array();
    $replacer['site_name'] = $this->site_name;
    $replacer['nama'] = $nama;
    $replacer['activation_link'] = $link;
    $this->seme_email->flush(); //optional
    $this->seme_email->replyto($this->site_name,$this->site_replyto);
    $this->seme_email->from($this->site_email,$this->site_name);
    $this->seme_email->subject('Registration Successful');
    $this->seme_email->to($email,$nama);
    $this->seme_email->template('account_register');
    $this->seme_email->replacer($replacer);
    $this->seme_email->send();
  }
}
