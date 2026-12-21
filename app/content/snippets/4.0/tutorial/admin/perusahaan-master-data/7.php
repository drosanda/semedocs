<?php
/**
 * Core class for all controller
 *   contains general purpose methods that nice to have in all controllers
 *
 * @version 1.0.0
 *
 * @package Core\Controller
 * @since 1.0.0
 */
class JI_Controller extends \SENE_Controller
{
    protected $user_login = false;
    protected $admin_login = false;
    private $session_current = null;
    
    public function __construct()
    {
        parent::__construct();
        $this->session_current_check();
    }

    public function session_current_check()
    {
        $session = $this->session_current;
        if (!is_null($session) && isset($session->user->id) && isset($session->admin->id)) {
            return  $session;
        }

        $session = $this->getKey();
        if (!is_object($session)) {
            $session = new stdClass();
            $session->user = new stdClass();
            $session->admin = new stdClass();
        }
        if (!isset($session->user)) {
            $session->user = new stdClass();
        }
        if (isset($session->user->id)) {
            $this->user_login = true;
        }

        if (!isset($session->admin)) {
            $this->sessions->admin = new stdClass();
        }
        if (isset($session->admin->id)) {
            $this->admin_login = true;
        }
        $this->session_current = $session;

        return $this;
    }

    protected function config_semevar($key, $default='')
    {
        if (isset($this->config->semevar->{$key})) {
            return $this->config->semevar->{$key};
        } else {
            return $default;
        }
    }

    public function __init()
    {
        $data = array();
        $data['sess'] = $this->session_current;

        return $data;
    }

    private function __json_response_default($data)
    {
        $data = array();
        $data["status"]  = (int) $this->status;
        $data["message"] = $this->message;
        $data["data"]  = $data;

        return $data;
    }

    protected function response_missing_required_parameter()
    {
        $this->status = 422;
        $this->message = 'One or more parameter was missing';
        header("HTTP/1.0 422 missing some required parameter(s)");
        $this->__json_out(array());
        die();
    }

    protected function response_no_data()
    {
        $this->status = 204;
        $this->message = 'No data';
        header("HTTP/1.0 204 no data");
        $this->__json_out(array());
        die();
    }

    protected function validate_id($id)
    {
        $id = intval($id);
        if ($id <= 0) {
            $id = 0;
        }

        if (empty($id)) {
            $this->response_missing_required_parameter();
        }

        return $id;
    }

    /**
     * API need to protected from unauthorized access
     *
     * @param  mixed $dt input object or array
     * @return string     sting json formatted with its header
     */
    public function __protect_api($data=array())
    {
        if (!$this->admin_login) {
            $this->status = 400;
            $this->message = 'Login required';
            header("HTTP/1.0 400 Login required");
            $this->__json_out($data);
            die();
        }
    }

    private function sorting_direction()
    {
        $sorting_direction = strtoupper($this->input->post("sSortDir_0", 'DESC'));
        if ($sorting_direction != "ASC") {
            return 'DESC';
        } else {
            return 'ASC';
        }
    }

    private function sorting_column()
    {
        return trim(strtoupper($this->input->post("iSortCol_0", 'id')));
    }

    private function filter_keyword()
    {
        return trim(strip_tags($this->input->post("sSearch", '')));
    }

    /**
     * Build data table request
     *
     * @return object     datatable request object
     */
    public function __datatable_request()
    {
        $datatable_request = new stdClass();
        $datatable_request->sorting =  new stdClass();
        $datatable_request->sorting->column = $this->sorting_column();
        $datatable_request->sorting->direction = $this->sorting_direction();
        $datatable_request->filter = new stdClass();
        $datatable_request->filter->keyword = $this->filter_keyword();
        $datatable_request->pagination = new stdClass();
        $datatable_request->pagination->page = $this->input->post("iDisplayStart");
        $datatable_request->pagination->size = intval($this->input->post("iDisplayLength", 0));
        
        return $datatable_request;
    }

    /**
     * Procedure for output the json formatted string
     *   to HTTP Response
     *
     * @param  mixed $dt input object or array
     * @return string     sting json formatted with its header
     */
    public function __json_out($data)
    {
        $this->lib('sene_json_engine', 'sene_json');
        $this->sene_json->out($this->__json_response_default($data));
        die();
    }
    

    /**
     * Procedure for generating output for datatable response
     *   on JSON format
     * 
     * This can be consumed for DataTable Ajax request API
     *
     * @param array $data    array of object
     * @param int   $count   number of counted row
     * @param array $another array of array for addition information
     * 
     * @return      Datatable array of array response
     */
    public function __json__datatable($data, $count, $another=array())
    {
        $this->lib('sene_json_engine', 'sene_json');
        $rdata = array();
        if (!is_array($data)) {
            $data = array();
        }
        $dt1 = array();
        $dt2 = array();
        if (!is_array($data)) {
            trigger_error('jsonDataTable first params need array!');
            die();
        }
        foreach ($data as $dat) {
            $dt2 = array();
            if (is_int($dat)) {
                trigger_error('[ERROR: '.$dat.'] Data table not well performed because a query execution error!');
            }
            foreach ($dat as $dt) {
                $dt2[] = $dt;
            }
            $dt1[] = $dt2;
        }

        if (is_array($another)) {
            $rdata = $another;
        }
        $rdata['data'] = $dt1;
        $rdata['recordsFiltered'] = $count;
        $rdata['recordsTotal'] = $count;
        $rdata['status'] = (int) $this->status;
        $rdata['message'] = $this->message;
        $this->sene_json->out($rdata);
        die();
    }

    public function index() { }
}
