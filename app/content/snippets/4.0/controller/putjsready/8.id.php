class Home extends SENE_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->setTheme('home');
  }
  public function index()
  {
    $data = array();
    $this->putThemeContent('home/home',$data);
    $this->putJsReady('home/home_bottom',$data);
    $this->loadLayout('col-1',$data);
    $this->render();
  }
}
