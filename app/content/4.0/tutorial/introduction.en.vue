<template>
              <h1 class="">Introduction</h1>
              <p>
                Before starting the tutorial, you have to do which is described on the <DocLink to="/4.0/requirements" target="_blank">requirements <i class="fa fa-window-restore"></i></DocLink> first.
                The goals for this tutorial is, how to interacted with View and Controller. Model interaction will be explored at next tutorial.
                Ok, lets get started!.
              </p>

              <h2>Hello World! part 1</h2>
              <p>
                Hello World is often used to illustrate the basic syntax of a programming language.
                But on Seme Framework, Hello World used to checked the basic MVC purpose.
              </p>

              <h3>Configuration adjustment</h3>
              <p>
                We assumed that you put Seme Framework which is described In the <DocLink to="/4.0/downloads" target="_blank">Download &amp; Install <i class="fa fa-window-restore"></i></DocLink> page.
                After that, start the XAMPP and open <code>http://localhost/seme_framework</code>.
              </p>

              <h3>Controller</h3>
              <p>
                On Seme Framework, the default controller named <code>home.php</code> with its class name <code>Home</code> too.
                First, open files located at <code>app/controller/home.php</code>.
                If the file does not exist, create one.
              </p>

              <CodeSnippet src="4.0/tutorial/introduction/1" />

              <p>And then open <code>http://localhost/seme_framework</code>, it should show Hello World!.</p>
              <img width="774" height="262" src="/img/hello-world.png" alt="hello world result" />

              <hr>
              <h2>Hello World! part 2</h2>
              <p>
                On hello worl part 2, we will practice about Seme Framework view, view component, and theme also loading a theme and view in a controller.
              </p>
              <h3>View</h3>
              <p>
                On this tutorial we will learn how to render the view with theme and passing the data from controller to view passed by controller.
              </p>

              <div class="message is-success">
                <div class="message-body">
                  <p>This tutorial using Bootstrap version 3, before that using <a href="https://materializecss.com/" target="_blank">materializeCSS <i class="fa fa-external-link"></i></a> as the CSS Library.</p>
                </div>
              </div>

              <h4>Create Theme: <u>front</u>.</h4>
              <p>Before start, we have to understand the theme directory structure.</p>

              <CodeSnippet src="4.0/tutorial/introduction/2" />
              <p>Check the <code>app/view/front/</code> directory, create directory if does not exists.</p>
              <p>Check the <code>app/view/front/layout/</code> directory, create directory if does not exists.</p>
              <p>Check the <code>app/view/front/layout/partials/</code> directory, create directory if does not exists.</p>

              <h5>File theme.json</h5>
              <p>
                File <code>theme.json</code> purpose is to define the css that are required for creating the Theme.
                Open files located at <code>app/view/front/theme.json</code>.
                If the file does not exists, create one. And then, put this code on it.
              </p>

              <CodeSnippet src="4.0/tutorial/introduction/3" />
              <p>
                Learn more about <DocLink to="/4.0/view/theme_json/" target="_blank">theme.json <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h5>File script.json</h5>
              <p>
                File <code>script.json</code> purpose is to define the javascript that are required for creating the Theme.
                We will define the which scripts to load. Open files located at <code>app/view/front/script.json</code>.
                If the file does not exists, create one. And then, put this code on it.
              </p>

              <CodeSnippet src="4.0/tutorial/introduction/4" />
              <p>
                Learn more about <DocLink to="/4.0/view/script_json/" target="_blank">script.json <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h5>Create HTML Main layout</h5>
              <p>
                Seme Framework support HTML main layout for rendering html, javascript, and content.
                Open files located at <code>app/view/front/layout/one_column.php</code>.
                If the file does not exists, create one. And then, put this code on it.
              </p>

              <CodeSnippet src="4.0/tutorial/introduction/5" />

                <div class="message is-info">
                  <div class="message-body">
                    <p>There is only one variable can pass through the view from controller.</p>
                    <p>So, we have to put any variable that will pass into view in single array.</p>
                    <p>In this example we use <code>$data</code> variable in controller.</p>
                  </div>
                </div>

                <h5 id="view_html_head">Separated HTML head</h5>
                <p>
                  Seme Framework support separated layout element for maximizing reusable components.
                  To do so open files located at <code>app/view/front/layout/partials/head.php</code>.
                  If the file does not exists, create one. And then, put this code on it.
                </p>

                <CodeSnippet src="4.0/tutorial/introduction/6" />

                <div class="message is-info">
                  <div class="message-body">
                    <p>Seme Framework theme engine required these files to work properly:</p>
                    <ol>
                      <li><code>theme.json</code>,</li>
                      <li><code>script.json</code>,</li>
                      <li>and a layout <code>layout/one_column.php</code> </li>
                    </ol>
                    <p>So, we have to put any variable that will pass into view in single array.</p>
                  </div>
                </div>

                <div class="message is-info">
                  <div class="message-body">
                    <p><code>$data[&#x27;hello&#x27;]</code> from controller, will be auto extracted into <code>$hello</code> variable in view.</p>
                    <p>As well as with the other array keys, will be auto extracted.</p>
                  </div>
                </div>

                <h5>Create the Content</h5>
                <p>
                  Seme Framework support separated theme content. This content will be rendered on inner main layout.
                  To do so, open files located at <code>app/view/front/home/home.php</code>.
                  If the file does not exists, create one.
                  And then, put this code on it.
                </p>

                <CodeSnippet src="4.0/tutorial/introduction/7" />

                <h5>Implement on the Controller</h5>
                <p>After creating a theme with its content, now we have to integrating it from controller.</p>
                <p>To do so, open <code>app/controller/home.php</code> and then change the source code with this code:</p>

                <CodeSnippet src="4.0/tutorial/introduction/8" />
                <h5>Test the Result</h5>
                <p>For testing the result, open <code>http://localhost/seme_framework</code> from browser and then lets we see what we got.</p>
                <img width="2248" height="618" src="/img/tutorial/introduction/6a.png" />

                <hr>

                <h2>Bonus Mission</h2>
                <p>
                  With the main layout that we have created before, we can include and render javascript using Seme Framework.
                  For achieving this, first create the file <code>app/view/front/home/home_bottom.php</code>.
                  And then, put this code on it.
                </p>

                <CodeSnippet src="4.0/tutorial/introduction/9" />

                <p>After that, we have to load the home bottom from <code>app/controller/home.php</code>.</p>

                <CodeSnippet src="4.0/tutorial/introduction/10" />

                <p>
                  To test it, open <code>http://localhost/seme_framework</code> using browser.
                  It should show an <code>javascript alert()</code>, view with loaded CSS, and show H1 with content Hello World from view and using theme.
                </p>

                <img width="2178" height="598" src="/img/tutorial/introduction/7.png" alt="screenshot result from bonus task" />
                <hr>

  <div class="nav-bottom">
            <div class="nav-bottom-left">
              <DocLink to="/4.0/tutorial/" class="btn">
                <i class="fa fa-chevron-left"></i>
                Tutorials
              </DocLink>
            </div>
            <div class="nav-bottom-right">
              <DocLink to="/4.0/tutorial/notfound-page/" class="btn">
                Customize Notfound Page
                <i class="fa fa-chevron-right"></i>
              </DocLink>
            </div>
          </div>
</template>

<script>
export const meta = {
  title: 'Tutorial: Introduction',
  description: 'Learn more about introduction tutorial of Seme Framework 4 through this documentation.'
}
</script>
