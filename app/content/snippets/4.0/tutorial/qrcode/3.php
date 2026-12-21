public function __json_out2($dt)
{
    $this->lib('sene_json_engine', 'sene_json');
    $data = array();
    $data["status"]  = (int) $this->status;
    $data["message"] = $this->message;
    $data["data"]  = $dt;
    $this->sene_json->out($data);
    die();
}
