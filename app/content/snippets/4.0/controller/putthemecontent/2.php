class Home extends \SENE_Controller {
    public function __construct() {
        parent::__construct();
        $this->setTheme('front');
    }

    public function index() {
        $data = [
            'title' => 'Welcome'
        ];
        $this->putThemeContent("home/home", $data);  // this method will be loaded views under app/view/front/home/bottom.php
        $this->putJsContent("home/home_bottom", $data);
        $this->loadLayout('single_column_layout', $data);
        $this->render();
    }
}
