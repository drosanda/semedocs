<template>
              <h1 class="">Introduction</h1>
              <p>Before starting the tutorial, you have to do which is described on the <DocLink to="/3.2/requirements">requirements</DocLink> first.</p>
              <p>The goals for this tutorial is, how to interacted with View and Controller. Model interaction will be explored at next tutorial.</p>
              <p>Ok, lets get started!.</p>

              <h2>Hello World!</h2>
              <p>Hello World is often used to illustrate the basic syntax of a programming language.</p>
              <p>But on Seme Framework, Hello World used to checked the basic MVC purpose.</p>

              <h3>Configuration adjustment</h3>
              <p>We assumed that you put Seme Framework which is described In the <DocLink to="/3.2/download">Download &amp; Install</DocLink> page.</p>
              <p>After that, start the XAMPP and open <code>http://localhost/seme_framework</code>.</p>

              <h3>Controller</h3>
              <p>On Seme Framework, the default controller named <code>home.php</code> with its class name <code>Home</code> too.</p>
              <p>
                First, open files located at <code>app/controller/home.php</code>.
                If the file does not exist, create one.
              </p>

              <CodeSnippet src="3.2/tutorial/introduction/1" />

              <p>And then open <code>http://localhost/seme_framework</code>, it should show Hello World!.</p>
              <img width="774" height="262" src="/img/hello-world.png" alt="hello world result" />

              <hr>

              <h3>View</h3>
              <p>On this tutorial we will learn how to render the view with theme and passing the data from controller to view passed by controller.</p>

              <div class="message is-success">
                <div class="message-body">
                  <p>This tutorial using <a href="https://materializecss.com/" target="_blank">materializeCSS</a> as the CSS Library.</p>
                </div>
              </div>

              <h4>Create Theme: <u>front</u>.</h4>
              <p>Before start, we have to understand the theme directory structure.</p>

              <CodeSnippet src="3.2/tutorial/introduction/2" />
              <p>Check the <code>app/view/front/</code> directory, create directory if does not exists.</p>
              <p>Check the <code>app/view/front/page/</code> directory, create directory if does not exists.</p>
              <p>Check the <code>app/view/front/page/html/</code> directory, create directory if does not exists.</p>

              <h5>File theme.json</h5>
              <p>File theme.json purpose is to define the css that are required for creating the Theme.</p>
              <p>Open files located at <code>app/view/front/theme.json</code>.</p>
              <p>If the file does not exists, create one. And then, put this code on it.</p>


              <CodeSnippet src="3.2/tutorial/introduction/3" />

              <h5>File script.json</h5>
              <p>File script.json purpose is to define the javascript that are required for creating the Theme.</p>
              <p>We will define the which scripts to load. Open files located at <code>app/view/front/script.json</code>.</p>
              <p>If the file does not exists, create one. And then, put this code on it.</p>

              <CodeSnippet src="3.2/tutorial/introduction/4" />

              <h5>Create HTML Main layout</h5>
              <p>Seme Framework support HTML main layout for rendering html, javascript, and content.</p>
              <p>Open files located at <code>app/view/front/page/col-1.php</code>.</p>
              <p>If the file does not exists, create one. And then, put this code on it.</p>

              <CodeSnippet src="3.2/tutorial/introduction/5" />

              <div class="message is-info">
                <div class="message-body">
                  <p>There is only one variable can pass through the view from controller.</p>
                  <p>So, we have to put any variable that will pass into view in single array.</p>
                  <p>In this example we use <code>$data</code> variable in controller.</p>
                </div>
              </div>

              <h5>Separated HTML head</h5>
              <p>Seme Framework support separated layout element for maximizing reusable components.</p>
              <p>To do so open files located at <code>app/view/front/page/html/head.php</code>.</p>
              <p>If the file does not exists, create one. And then, put this code on it.</p>

              <CodeSnippet src="3.2/tutorial/introduction/6" />

              <div class="message is-info">
  <div class="message-body">
                <p>Seme Framework theme engine required these files to work properly:</p>
                <ol>
                  <li><code>theme.json</code>,</li>
                  <li><code>script.json</code>,</li>
                  <li>and a layout <code>page/col-1.php</code> </li>
                </ol>
                <p>So, we have to put any variable that will pass into view in single array.</p>
              </div></div>

              <div class="message is-info">
  <div class="message-body">
                <p><code>$data[&#x27;hello&#x27;]</code> from controller, will be auto extracted into <code>$hello</code> variable in view.</p>
                <p>As well as with the other array keys, will be auto extracted.</p>
              </div></div>

              <h5>Create the Content</h5>
              <p>Seme Framework support separated theme content. This content will be rendered on inner main layout.</p>
              <p>To do so, open files located at <code>app/view/front/home/home.php</code>.</p>
              <p>If the file does not exists, create one.</p>
              <p>And then, put this code on it.</p>

              <CodeSnippet src="3.2/tutorial/introduction/7" />

              <h5>Implement on the Controller</h5>
              <p>After creating a theme with its content, now we have to integrating it from controller.</p>
              <p>To do so, open <code>app/controller/home.php</code> and then change the source code with this code:</p>

              <CodeSnippet src="3.2/tutorial/introduction/8" />
              <h5>Test the Result</h5>
              <p>For testing the result, open <code>http://localhost/seme_framework</code> from browser and then lets we see what we got.</p>
              <img width="2248" height="618" src="/img/tutorial/introduction/6a.png" />

              <hr>

              <h4>Bonus Mission</h4>
              <p>With the main layout that we have created before, we can include and render javascript using Seme Framework.</p>
              <p>For achieving this, first create the file <code>app/view/front/home/home_bottom.php</code>.</p>
              <p>And then, put this code on it.</p>
              <highlight-code lang="javascript">alert(&#x27;This is Hello World from app/view/home/home_bottom.php&#x27;);</highlight-code>
              <p>After that, we have to load the home bottom from <code>app/controller/home.php</code>.</p>

              <CodeSnippet src="3.2/tutorial/introduction/9" />

              <p>To test it, open <code>http://localhost/seme_framework</code> using browser.</p>
              <p>It should show an alert, view with loaded CSS, and show H1 with content Hello World from view and using theme.</p>

              <img width="2178" height="598" src="/img/tutorial/introduction/7.png" alt="screenshot result from bonus task" />
              <hr>
</template>

<script>
export const meta = {
  title: 'Tutorial: Introduction',
  description: 'Learn more about introduction tutorial of Seme Framework version 3.2.5 through this documentation.'
}
</script>
