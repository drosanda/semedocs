<?php
/**
 * Main controller: contains about methods and protperties that automtically included after extending in a class
 */
class JI_Controller extends SENE_Controller
{
  // required function for triggering parent class
  public function __construct()
  {
    parent::__construct();
  }

  /**
   * Output the json formatted string
   * @param  mixed $dt input object or array
   * @return string     sting json formatted with its header
   */
  public function __json_out($dt)
  {
    $this->lib('sene_json_engine', 'sene_json');
    $data = array();
    if (isset($_SERVER['SEME_MEMORY_VERBOSE'])) {
        $data["memory"] = round(memory_get_usage()/1024/1024, 5)." MBytes";
    }
    $data["status"]  = (int) $this->status;
    $data["message"] = $this->message;
    $data["data"]  = $dt;
    $this->sene_json->out($data);
    die();
  }

  //required function from abstract class
  public function index(){ }
}
