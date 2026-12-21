class Home extends SENE_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->setTheme('homepage');
  }
  public function index()
  {
    $data = array();
    $data['contoh'] = 'this is an example';
    $this->view('contoh',$data);
  }
}
