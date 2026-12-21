<template>
              <h1 class="">Admin Introduction</h1>
              <p>
                This time we will build an admin page in Seme Framework 4. Let's take a look at an example of the admin interface we are going to build below.
              </p>
              <div class="" style="padding-top: 1%; padding-left: 15%; padding-right: 15%; padding-top: 5%; ">
                <img width="1169" height="901" src="/img/tutorial/admin/example-result.png" alt="Seme Framework hello world controller" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);
  -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);
  -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>
              <hr>

              <h2 id="part1">Setting Up the Admin URL</h2>
              <p>
                Before getting started, make sure to check the admin secret URL setting. It can be found in the file <code>app/config/development.php</code>, in the variable <code>$admin_secret_url</code>.
                The default value is <code>admin</code>.
              </p>

              <h3>Adjusting the configuration</h3>
              <p>
                We will try changing the value of <code>$admin_secret_url</code>.
                For this example, set it to <code>adminxx</code>.
              </p>

              <h3>Controller</h3>
              <p>
                Seme Framework has a default controller named <code>home.php</code> with a class of the same name, <code>Home</code>.
                First, open the file located at <code>app/controller/admin/home.php</code>.
                If the file or directory does not exist, create it first.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/1" />

              <p>
                After that, start XAMPP and open <code>http://localhost/seme_framework/adminxx</code> in Google Chrome or Firefox.
              </p>

              <div class="" style="padding: 7%;">
                <img width="1127" height="671" alt="Hello World" src="/img/tutorial/admin/intro-1.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>

              <p>
                If the result looks like the picture, the admin setup is correct. Then set the value back to <code>$admin_secret_url = &#x22;admin&#x22;;</code>.
              </p>
              <hr>

              <h2 id="part2">Creating the Admin Interface</h2>
              <p>
                This time we will create the admin interface along with its theme. But before that, we will create the admin theme first.
                First, we will set up script.json and theme.json, which are the main requirements for creating a theme.
                After that, we will split a complete HTML template page into several layouts and view parts / components.
                Finally, we will create a sample page for the admin interface.
              </p>
              <div class="message is-success">
                <div class="message-body">
                  <p>This tutorial uses the admin theme from <a href="https://cenah.co.id/" target="_blank">cenah.co.id <i class="fa fa-external-link"></i></a> as its CSS and JS library.</p>
                </div>
              </div>
              <p>
                Below is an overview of the file structure we will create for the admin theme and interface:
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/2" />

              <div class="message is-info">
                <div class="message-body">
                  <p>Check the directory <code>app/controller/admin/</code>; if it does not exist, please create it.</p>
                  <p>Check the directory <code>app/view/admin/</code>; if it does not exist, please create it.</p>
                  <p>Check the directory <code>app/view/admin/page/</code>; if it does not exist, please create it.</p>
                  <p>Check the directory <code>app/view/admin/page/partials/</code>; if it does not exist, please create it.</p>
                </div>
              </div>

              <h3>Creating script.json &amp; theme.json</h3>
              <p>
                The <code>script.json</code> file defines which JavaScript (JS) files are used by the theme.
                Open the file located at <code>app/view/admin/script.json</code>.
                This file is executed at the end, right before the closing BODY tag of the HTML.
                If it does not exist yet, create the file and <i>paste</i> the code below into it.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/3" />
              <p>
                Next, we will create the <code>theme.json</code> file, which defines which CSS files are used by the theme.
                Open the file located at <code>app/view/admin/theme.json</code>.
                This file is executed in the HEAD section of the HTML.
                If it does not exist yet, create the file and <i>paste</i> the code below into it.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/4" />
              <p>
                Learn more about <DocLink to="/4.0/view/script_json/" target="_blank">script.json <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h3>Creating the HTML wrapper or HTML layout</h3>
              <p>
                For the main HTML layout of the admin, we will create 2 types: a 1-column layout and a 2-column layout with a menu on the left.
                Let's start with the 1-column layout in the file <code>app/view/admin/page/col-1.php</code>.
                Then copy and <i>paste</i> the code below into it.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/5" />

              <p>
                After that, we will create the 2-column layout with the menu on the left in the file <code>app/view/admin/page/col-2-left.php</code>.
                If the file does not exist yet, create it and then copy and <i>paste</i> the code below into it.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/6" />

              <h3>Splitting the HTML parts / components</h3>
              <p>This time, the HTML is split into more parts than in the Front. The parts we will separate are:</p>
                <ul>
                  <li>head.php, for the HTML head</li>
                  <li>header.php, for the menu and HTML content placed in the header</li>
                  <li>global_message.php, for the error components displayed across all page components</li>
                  <li>navbar.php, for the content of the navigation bar menu</li>
                  <li>sidebar.php, for the content of the left sidebar menu</li>
                  <li>sidebar_alt.php, for the content of the right (alternative) sidebar menu</li>
                  <li>foot.php, for additional navigation components such as <em>back to top</em></li>
                  <li>footer.php, for the information at the end (bottom) of the page</li>
                </ul>
              <p>
                First, we will separate the HEAD part of the HTML and store it in this file: <code>app/view/admin/page/partials/head.php</code>.
                If it does not exist yet, create the file and copy and <i>paste</i> the code below into it.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/7" />

              <p>
                Next, we will separate the header component into <code>app/view/admin/page/partials/header.php</code>.
                Please copy and paste the code below.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/8" />

              <p>
                After that, the global message component goes in <code>app/view/admin/page/partials/global_message.php</code>.
                If it does not exist yet, create the file and copy and <i>paste</i> the code below into it.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/9" />

              <p>
                Then the navigation bar component goes in <code>app/view/admin/page/partials/navbar.php</code>.
                If it does not exist yet, create the file and copy and <i>paste</i> the code below into it.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/10" />

              <p>
                Next is the sidebar menu component, displayed on the left side of the admin page. Its code goes in <code>app/view/admin/page/partials/sidebar.php</code>.
                If it does not exist yet, create the file and copy and <i>paste</i> the code below into it.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/11" />

              <p>
                Now we will create the alternative sidebar.
                We will not use this file yet, but we prepare it for the next tutorials.
                If it does not exist yet, create the file at <code>app/view/admin/page/partials/sidebar_alt.php</code>, then copy and <i>paste</i> the code below into it.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/12" />

              <p>
                Now we will create the wrapper for the footer in <code>app/view/admin/page/partials/foot.php</code>. Create the file and then copy and <i>paste</i> the code below into it.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/13" />

              <p>
                Finally, we will create the footer for the admin page in <code>app/view/admin/page/partials/footer.php</code>. Please copy and <i>paste</i> the code below into it.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/14" />

              <h3>Creating sample content for the Admin theme</h3>
              <p>
                After splitting the HTML components, we will create an example main page for the admin.
                We will fill this main page with a dashboard in the next tutorial.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/introduction/15" />

              <h5>Implementation in the Controller</h5>
              <p>
                Now that the theme and its content are ready, it is time to integrate everything, from the Controller to the view.
                To do that, open the file <code>app/controller/admin/home.php</code> and <b>replace</b> (<em>edit</em>) its content with the code below:
              </p>
              <CodeSnippet src="4.0/tutorial/admin/introduction/16" />
              <div class="message is-info">
                <div class="message-body">
                  <p>
                    In this controller class we still <code>extends</code> from <code>SENE_Controller</code>.
                    In the next tutorial, we will change it.
                  </p>
                </div>
              </div>

              <h5>Viewing the result</h5>
              <p>To see the result of this theme, simply open <code>http://localhost/seme_framework/admin/</code> in Google Chrome or Firefox.</p>
              <p>Then check whether the result matches the <i>screenshot</i> below.</p>

              <div class="" style="padding: 7%;">
                <img width="1372" height="675" src="/img/tutorial/admin/intro-1-end.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/admin/login" class="btn">
              Tutorial: Admin Login
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Admin Introduction',
  description: 'This time we will build an admin page in Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
