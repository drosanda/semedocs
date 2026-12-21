<template>
            <h1 class="">Menggunakan Session</h1>
  					<p>Seme Framework comes with built-in session manager which stored to <code>$_SESSION</code> array with randomize string that define through <DocLink to="/4.0/configuration/session/">configuration</DocLink>. Method <code>setKey()</code> from Sene_controller allowed you to pass array of object or objects to save in session. And Method <code>getKey()</code> allowed to get any stored value to session. Here is the example</p>
  					<pre>
  class Home extends SENE_Controller{
  &#x9;public function __construct(){
  &#x9;&#x9;parent::__construct();
  &#x9;}
  &#x9;private function __init(){
  &#x9;&#x9;$data = array();
  &#x9;&#x9;$sess = $this-&#x3E;getKey();
  &#x9;&#x9;if(!isset($sess-&#x3E;user_login)) $sess-&#x3E;user_login = 0;
  &#x9;&#x9;if(!isset($sess-&#x3E;user)) $sess-&#x3E;user = new stdClass();
  &#x9;&#x9;if(isset($sess-&#x3E;user-&#x3E;id)) $sess-&#x3E;user_login = 1;
  &#x9;&#x9;$this-&#x3E;setKey($sess);
  &#x9;&#x9;$data[&#x27;sess&#x27;] = $sess;
  &#x9;&#x9;return $data;
  &#x9;}
  &#x9;public function index(){
  &#x9;&#x9;$data = $this-&#x3E;__init();
  &#x9;}
  &#x9;public function set_logged_in(){
  &#x9;&#x9;$sess = $this-&#x3E;getKey();
  &#x9;&#x9;if(!isset($sess-&#x3E;user_login)) $sess-&#x3E;user_login = 1;
  &#x9;&#x9;if(!isset($sess-&#x3E;user)) $sess-&#x3E;user = new stdClass();
  &#x9;&#x9;if(!isset($sess-&#x3E;user-&#x3E;id)) $sess-&#x3E;user-&#x3E;id = 1000;
  &#x9;&#x9;$this-&#x3E;setKey($sess);
  &#x9;}
  &#x9;public function set_logged_out(){
  &#x9;&#x9;$sess = $this-&#x3E;getKey();
  &#x9;&#x9;if(!isset($sess-&#x3E;user_login)) $sess-&#x3E;user_login = 0;
  &#x9;&#x9;if(!isset($sess-&#x3E;user)) $sess-&#x3E;user = new stdClass();
  &#x9;&#x9;if(!isset($sess-&#x3E;user-&#x3E;id)) $sess-&#x3E;user-&#x3E;id = 1000;
  &#x9;&#x9;unset($sess-&#x3E;user-&#x3E;id);
  &#x9;&#x9;$this-&#x3E;setKey($sess);
  &#x9;}
  }
  					</pre>
</template>

<script>
export const meta = {
  title: 'Menggunakan Session',
  description: 'Pelajari selengkapnya tentang Using Session from SENE_Controller on Seme Framework versi 4.0.0'
}
</script>
