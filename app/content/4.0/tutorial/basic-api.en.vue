<template>
              <h1 class="">Basic API</h1>
              <p>Application Programming Interface (API) usually built by developer for bridging frontend and backend.</p>
              <p>Seme Framework has functionality that can support for building API.</p>
              <p>In this tutorial you will learn about how to:</p>
              <ul>
                <li>Setup the json output using library.</li>
                <li>Create core controller for reusable function.</li>
                <li>Collect and input from form data and URI request.</li>
                <li>Do the Create, Retrieve, Update and Delete (CRUD) process to database.</li>
                <li>Test the API.</li>
              </ul>

              <h2>Prerequisites</h2>
              <p>For best result of this tutorial, you have to setup or installed the followings item:</p>
              <ul>
                <li>Running Apache and MySQL</li>
                <li>An IDE or Text Editor</li>
                <li>A Browser</li>
                <li><DocLink to="/4.0/tutorial/introduction">Completed the first tutorial</DocLink></li>
                <li><DocLink to="/4.0/tutorial/get-data">Completed the Get Data tutorial</DocLink></li>
              </ul>
              <p>Okay, lets get started!</p>

              <h2>The Structure</h2>
              <p>Before we proceed to coding phase, we have to learn about the directory and api result structure that we used to building the API.</p>
              <h3>Directory Structure</h3>
              <p>Here is the structure that we have to use.</p>

              <CodeSnippet src="4.0/tutorial/basic-api/1" />
              <p>We have to separated controller and the model too for avoiding mistake by add new directory to model and controller.</p>
              <h3>API response structure</h3>
              <p>There is many standard format for API response structure, but we use the most basic API structure on this tutorial.</p>

              <CodeSnippet src="4.0/tutorial/basic-api/2" />

              <div class="message is-info">
                <div class="message-body">
                  <p>While creating API, we doesn&#x27;t need the view, because API result will be rendered on controller.</p>
                </div>
              </div>

              <h2>Coding Phase</h2>
              <p>After understranding the structure, its time to implement the codes.</p>

              <h3>Create the default API</h3>
              <p>First thing first we have to create default API response for test basic functionality and basic api result structure.</p>
              <p>Create new directory under <code>app/controller/</code> named <code>api</code> and then create a file named <code>home.php</code>.</p>

              <CodeSnippet src="4.0/tutorial/basic-api/3" />


              <p>To test the functionality, just open <code>http://localhost/seme_framework/api/</code>.</p>

              <h3>Create the model</h3>
              <p>We have to create the model for communicating between PHP Server and Database server.</p>
              <p>Create new directory under <code>model</code> named <code>api</code>, and then create a file named <code>a_apikey_model.php</code>.</p>
              <p>In the model we have to add some method such as insert, update, delete, get by id, get all data.</p>


              <CodeSnippet src="4.0/tutorial/basic-api/4" />

              <h3>Create the controller for apikey</h3>
              <p>After create model, now we have to create controller for CRUD.</p>


              <CodeSnippet src="4.0/tutorial/basic-api/5" />

              <h2>Test the API</h2>
              <p>After Completed the code, we can test the code by using <a href="https://www.postman.com/downloads/" target="_blank">Postman</a> or create own test runner.</p>

              <div class="message is-info">
                <div class="message-body">
                  <p>Seme Framework has supported for creating own test runner for testing the API.</p>
                </div>
              </div>

              <h3>Test apikey List</h3>
              <p>To test apikey list, you can open url directly in your browser to <code>http://localhost/seme_framework/api/apikey/</code>.</p>
              <p>But, for another another function you have to tested it by using runner.</p>
              <p>Here is some example for testing API through Postman.</p>

              <h4>Create</h4>
              <p>The test result for create data</p>
              <img width="1336" height="1106" alt="postman create" src="/img/tutorial/basic-api/postman-create.png" />

              <h4>Edit</h4>
              <p>The test result for edit data</p>
              <img width="1336" height="1106" alt="postman edit" src="/img/tutorial/basic-api/postman-edit.png" />

              <h4>Delete</h4>
              <p>The test result for delete data</p>
              <img width="1336" height="1106" alt="postman delete" src="/img/tutorial/basic-api/postman-delete.png" />

              <p>Well done, if you facing any problem do not hestitate to open the <a href="https://github.com/drosanda/seme-framework/issues/new" target="_blank">issue</a> on our github page.</p>
              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/get-data/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Get Data
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/uri_routing/" class="btn">
              Uri Routing
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Tutorial: Create basic API',
  description: 'Learn more about creating API by using Seme Framework 4 through this documentation.'
}
</script>
