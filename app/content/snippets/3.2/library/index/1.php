Class Home extends SENE_Controller {

  public function __construct(){
    parent::__construct();
    $this->lib('sene_json_engine','sene_json');
  }
  public function index(){
    $data = array();
    $data["status"]  = 200;
    $data["message"] = 'Hello we just use json right here, Yi-Ha!';
    $data["result"]  = array();
    $this->sene_json->out($data);
  }
}
