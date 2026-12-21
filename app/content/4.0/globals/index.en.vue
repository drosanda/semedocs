<template>
              <h1 class="">Global Variables and Functions</h1>
              <p>Like the other framework, Seme Framework has several global Variables and Functions that you can use for your web app.</p>

              <h2 id="base_url">base_url()</h2>
              <p>This global function return full path url. Please make sure your <code>$base_url</code> are set properly for each <DocLink to="/4.0/configuration/">configurations</DocLink>.</p>

              <h2>base_url_admin()</h2>
              <p>This global function return full path url for admin secret url. Please make sure your <code>$base_url_admin</code> are set properly for each <DocLink to="/4.0/configuration/">configurations</DocLink>.</p>

              <h2>Controller::debug()</h2>
              <p>This global function will echo pre formatted text for debugging purpose.</p>

              <h2>dd()</h2>
              <p>Same as <code>Controller::debug()</code> this global function will echo pre formatted text for debugging purpose.</p>


              <h2>$__forward</h2>
              <p>This global variable used by view for forwarding variable between <DocLink to="/4.0/view">view</DocLink>.</p>

              <h3>Example</h3>
              <p>Lets say we have view structure like below:</p>

              <CodeSnippet src="4.0/globals/index/1" />

              <p>On col-1.php we will call <code>html/header.php</code> and from then will called <code>html/navbar.php</code>.</p>

              <CodeSnippet src="4.0/globals/index/2" />

              <p>So that all the contents of the variables are passed inside <code>html/header.php</code> can be pass through into <code>html/header.php</code> by using <code>$__forward</code> variable.</p>

              <p>And here is the impementation.</p>

              <CodeSnippet src="4.0/globals/index/3" />

              <h2 id="fungsi_redir" class="">Redir Method (Redirect)</h2>
              <p><code>redir</code> method purpose for redirecting current page in a controller to another url.
                This method has 3 parameters:</p>
                <ul>
                    <li><code>target_url</code> *mandatory, contains string of target URL.</li>
                    <li><code>waiting_time</code> default: 0, wait time before redirect in second(s).</li>
                    <li><code>redirect_method</code> default: 0, if 1 redirect method using HTML otherwise using PHP header.</li>
                </ul>

              <h3 class="">Example</h3>
              <p>
                Here is the example for redir method:
              </p>
              <CodeSnippet src="4.0/globals/index/4" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/constants/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Constants
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/" class="btn">
              Class Model
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Global Variables and Functions',
  description: 'Learn more about Global Variables and Functions of Seme Framework version 4 through this documentation.'
}
</script>
