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
    $this->setAuthor('Daeng R',$data);
    $this->loadLayout('col-1',$data);

    // buffered view will be reseted
    $this->resetThemeContent();

    //this will be used
    $this->setAuthor('Daeng R',$data);
    $this->loadLayout('col-1',$data);
    $this->render();
  }
}
