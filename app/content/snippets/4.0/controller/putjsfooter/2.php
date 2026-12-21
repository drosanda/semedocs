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
    $this->putThemeContent('home/home',$data);
    $this->putJsFooter($this->cdn_url('skin/front/js/app.js'), 1);
    $this->loadLayout('col-1',$data);
    $this->render();
  }
}
