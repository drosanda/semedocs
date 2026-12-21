class Home extends SENE_Controller{
  var $public_var = 'Yi-Ha!';
  var $__underWear = 'My Private Things';
  public function __construct(){
    parent::__construct();
  }
  private function __processFile(){
    return true;
  }
  public function index(){
    echo '404 Notfound';
  }
}
