class Product extends SENE_Controller{
  public function __construct(){
    parent::__construct();
  }
  ...
  public function submit(){
    ...
    //example URL Request, localhost/seme_framework/product/submi
    //get form html example below
    $name = $this->input->post('name');
    $is_available = $this->input->post('is_available');
    ....
  }
  ...
}
