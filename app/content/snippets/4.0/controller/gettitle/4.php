class Home extends SENE_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->setTheme('front');
  }
  public function index()
  {
    ...
    $this->setTitle('Hello World!',$data);
    $this->loadLayout('col-1',$data);
    $this->render();
  }
}
