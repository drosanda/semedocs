abstract class SENE_Model
{
    // properties
    public $db;
    protected $directories;
    protected $config;
    public $field = array();

    //methods
    public function __construct();
    private function loadEngine(object $db = null);
    public function __encrypt(string $val): string;
    public function __decrypt(string $key): string;
}
