class Review extends SENE_Controller{
  public function __construct(){
    parent::__construct();
  }
  ..
  public function submit(){
    ...
    $product_id = $this->input->request('product_id');
    ...
  }
  ...
}
