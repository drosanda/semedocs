<template>
              <h1 class="">Creating the Admin Login Page</h1>
              <p>
                This tutorial covers how to create a login for the admin.
                The finished page will look roughly like this.
              </p>

              <div class="" style="padding: 7%;">
                <img width="1155" height="818" src="/img/tutorial/admin/login-admin-example.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>
              <p>
                To build it, we will go through the following steps:
              </p>
              <ol>
                <li>Set up JI Model and JI Controller</li>
                <li>Create the a_pengguna table and its sample data</li>
                <li>Create the a_pengguna concern and model</li>
                <li>Create the login and logout controllers</li>
                <li>Create the login view</li>
                <li>Add the &#x22;already logged in&#x22; validation to the controller</li>
              </ol>
              <p>
                The file structure looks like this:
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/1" />

              <h2 id="part1">Set Up JI Model and JI Controller</h2>
              <p>
                JI Controller and JI Model are used as helper classes for functions that are available in general, in both controllers and models.
                First, we will change the configuration so that Seme Framework loads JI_Model and JI_Controller.
                Edit the file <code>app/config/development.php</code> and change the <code>core_prefix</code> part as shown below
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/2" />

              <p>
                Still in the file <code>app/config/development.php</code>, jump to the end of the file and add the code below:
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/3" />

              <p>
                After that, we will create a new file at <code>app/core/ji_controller.php</code> and fill it with the code below.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/4" />

              <p>
                Next is the file <code>app/core/ji_model.php</code>; create it and fill it with the code below.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/5" />

              <h2 id="part2">Creating the a_pengguna Table and Its Sample Data</h2>
              <p>
                First, we will create a new table to store the <b>admin user</b> data.
                In this tutorial, the user data is stored in a table named <code>a_pengguna</code>.
                Make sure the database has been created and selected.
                Then <i>copy and paste</i> the SQL code below and run it in <b>PhpMyAdmin</b> or directly as a <b>MySQL</b> <i>query</i> to create the table automatically.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/6" />

              <p>
                After that, we will insert 1 sample admin account with the username <code>mimind</code> and the password <code>admin123*</code>.
                Then <i>copy and paste</i> the SQL code below and run it in <b>PhpMyAdmin</b> or directly as a <b>MySQL</b> <i>query</i> to add the new admin user.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/7" />

              <div class="message is-danger">
                  <div class="message-body">
                    <p>
                      Password hashing with MD5 is very familiar but no longer secure, 
                      because many libraries can reverse an MD5 hash back to the original string.
                      In this tutorial MD5 is used only as a simple form of encryption,
                      so that the password cannot be read directly.
                    </p>
                  </div>
              </div>
              <div class="message is-success">
                  <div class="message-body">
                    <p>
                      Later, in the next tutorials, we will <em>upgrade</em> the MD5 encryption method to a better one.
                    </p>
                  </div>
              </div>

              <h2 id="part3">Creating the Concern and Model for <code>a_pengguna</code></h2>
              <p>
                After importing the <code>a_pengguna</code> table into the database, it is time to create the <code>concern class</code> for the <code>a_pengguna</code> table.
                Create a new file at <code>app/model/a_pengguna_concern.php</code>, then <i>copy and paste</i> the code below and save the file.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/8" />
              <p>
                Now we will create the model scoped to the admin only. This means this model file will only be used under <code>controller/admin/</code>.
                This is done so the code is easy to maintain when changes come later.
                Next, create a new file at <code>app/model/admin/a_pengguna_model.php</code>, then <i>copy and paste</i> the code below and save the file.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/9" />

              <h2>Creating the View and Controller for the Login Page</h2>
              <p>
                Now we will create the view for the login page along with its controllers (login &amp; logout).
                First, we will create the layout view for login.
                Create a new file at <code>app/view/admin/page/login.php</code> and fill it with the code below.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/10" />

              <div class="message is-info">
                <div class="message-body">
                  <p>
                    The reason for creating a new layout is so that the HTML wrapper for login
                    can have a different design from the admin interface.
                  </p>
                </div>
              </div>

              <p>
                Now we will create the login form.
                Create a new file at <code>app/view/admin/login/home.php</code>,
                then <em>copy</em> and <em>paste</em> the code below into it.
              </p>
              <CodeSnippet src="4.0/tutorial/admin/login/11" />

              <p>
                Then create another new file at <code>app/view/admin/login/home_bottom.php</code> and leave it empty.
              </p>

              <div class="message is-info">
                <div class="message-body">
                  <p>
                    The file <code>app/view/admin/login/home_bottom.php</code> will later be used to store JavaScript code,
                    to make the login work with the Ajax method.
                  </p>
                </div>
              </div>

              <p>
                Now we move on to the controllers. First, create the logout controller at <code>app/controller/admin/logout.php</code>.
                Then <em>copy</em> and <em>paste</em> the code below.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/login/12" />

              <p>
                After that, we will create the login controller. This controller has 2 main functions: the first is displaying the login form (login page),
                and the second is processing the input submitted from the login form.
                Displaying the login form is done in the <code>index</code> method, while the login process is in <code>authorization</code>.
                Now create a new file at <code>app/controller/admin/login.php</code>, then <em>copy</em> and <em>paste</em> the code below.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/login/13" />

              <h2>Adding the Already-Logged-In Validation to the Controller</h2>
              <p>
                Some code in the file <code>app/controler/admin/home.php</code> needs to be changed.
                First, change the extended class from SENE_Controller to JI_Controller.
                After that, add a validation for when the admin is not logged in yet.
                Take a look at the code below, then adjust your code to match it.
              </p>

              <CodeSnippet src="4.0/tutorial/admin/login/14" />
              <div class="message is-info">
                <div class="message-body">
                  <p>
                    In this controller class we already <code>extends</code> from <code>JI_Controller</code>, unlike
                    the previous tutorial, which still used the default class from Seme Framework.
                  </p>
                </div>
              </div>

              <h2>Done...!</h2>
              <p>
                To try the result of this tutorial, open <code>http://localhost/seme_framework/admin/home</code> in your browser.
                The login page should appear.
              </p>

              <div class="" style="padding: 7%;">
                <img width="1155" height="818" src="/img/tutorial/admin/login-admin-example.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>

              <p>
                Then enter the username: <code>mimind</code> and the password: <code>admin123*</code>. If it succeeds, you should land on the sample admin page.
              </p>

              <div class="" style="padding: 7%;">
                <img width="1372" height="675" src="/img/tutorial/admin/intro-1-end.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/admin/introduction/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Intro: Admin
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/admin/perusahaan-master-data" class="btn">
              Tutorial: Company Master Data Module
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Login on the Admin Page',
  description: 'This tutorial creates a login for the admin page in Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
