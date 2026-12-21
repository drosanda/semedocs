class Blog extends SENE_Controller{
  public function __construct(){
    parent::__construct();
    $this->load('blog_model','bm'); #class scope model
  }
  public function index(){
    $id = 1;
    $di = array();

    $dis = array();
    $dis['id'] = 1;
    $dis['title'] = "Hello World";
    $dis['content'] = "Congratulation, your first blog!";
    $dis['date_publish'] = "NULL";
    $di[]=$dis;

    $dis = array();
    $dis['id'] = 2;
    $dis['title'] = "Seme Framework Awesome!";
    $dis['content'] = "Lorem lipsum dolor sit ame, what is lorem lipsum?";
    $dis['date_publish'] = "NOW()";
    $di[]=$dis;

    $res = $this->bm->inserts($id,$dis); //call the method on the model
    if($res){
      echo 'Success';
    }else{
      echo 'failed';
    }
  }
}
