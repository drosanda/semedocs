<template>
  <h1 class="">Create Static Page in Seme Framework</h1>
  <p><em>Note: This tutorial assumes you&rsquo;ve downloaded and installed the Seme Framework in your development environment with correct configuration.</em></p>
  <h2>Prepare your environment</h2>
  <p>Development environment is the first step before we can run Seme Framework on your computer. Depends on what operating system (OS) that you have like Windows, Mac, or Linux this will have different action that we need to do. But, on this tutorial guide I will assume using Windows as operating system. Then, you need to download install XAMPP, you can skip this part if you already have XAMPP installed. After that, we need Git to be installed on your computer to download Seme Framework, you can skip this if you already have. Also you need text editor like VSCode. After all of that, we can proceed to next step.</p>
  <h3>Run the XAMPP</h3>
  <p>We use XAMPP because it was available to Windows, Linux, and then Mac as a software bundle that we can download and install manually and its free. After we download the XAMPP, then we installed it then the new menu will be shown in Start Menu called XAMPP Control Panel on start menu (Windows) or from launchpad (Linux / Mac). Click on start button for Apache and MySQL.</p>
  <h3>Download the Seme Framework</h3>
  <p>After git and XAMPP was installed, now we can download the Seme Framework through powershell. Please open powershell (Windows) or we , then type:</p>

  <CodeSnippet src="4.0/tutorial/static-page/1" />
  <p>Now, the Seme Framework was installed inside htdocs folder called seme_framework.</p>

  <h3>Check The Seme Framework is Run or Not</h3>
  <p>Open browser like Google Chrome or Firefox, and then fill the address bar with http://localhost/seme_framework. It should be show a line of text like this: "Thank you for using Seme Framework".</p>

  <h2>Create a Controller for Static Page</h2>
  <p>After we finished setup the Seme Framework, now we are ready to do some code by creating new controller to handle static page. A controller is simply a class that helps delegate work. It is the glue of your web application.</p>

  <p>For example, when a call is made to:</p>
  <CodeSnippet src="4.0/tutorial/static-page/2" />

  <p>We might imagine that there is a controller named "blog". The method being called on blog would be "detail". The blog method’s job could be to get the blog with article id 10, and render them on the page. Very often in MVC, you’ll see URL patterns that match:</p>
  <CodeSnippet src="4.0/tutorial/static-page/3" />
  <p>As URL schemes become more complex, this may change. But for now, this is all we will need to know.</p>
  <p>Create a file at `app/controller/blog.php` with the following code.</p>
  <CodeSnippet src="4.0/tutorial/static-page/4" />

  <p>You have created a class named Blog, with a index method and detail method that accepts one argument named $id. The Blog class is extending the SENE_Controller class. This means that the new pages class can access the methods and variables defined in the SENE_Controller class (kero/sine/SENE_Controller.php).</p>
  <p>The controller is what will become the center of every request to your web application. In very technical Seme Framework discussions, it may be referred to as the super object. Like any php class, you refer to it within your controllers as $this. Referring to $this is how you will load model, views, library and generally command the Seme Framework.</p>
  <p>Now you have created your first controller contains 2 methods, it is time to make some basic page template. </p>
  <h2>Web Page Template for View Component</h2>
  <p>We will be creating a web page template called "front". To make the page template is working in Seme Framework, we need to create several files.</p>

  <p>Create the a file to load all required css files at app/view/front/theme.json and add the following code:</p>

  <CodeSnippet src="4.0/tutorial/static-page/5" />

  <p>Then, we create create a file to load all required javascript files at app/view/front/script.json and add the following code:</p>
  <CodeSnippet src="4.0/tutorial/static-page/6" />

  <p>After we load all javascript and css files, now we need to create a layout file at app/view/front/page/single_column.php and add the following code:</p>
  <CodeSnippet src="4.0/tutorial/static-page/7" />

  <p>Now, we are ready to add another html template at app/view/front/page/html/head.php and add the following code:</p>
  <CodeSnippet src="4.0/tutorial/static-page/8" />

  <p>The head.php file will wrap all html codes under &lt;head&gt;&lt;/head&gt; tag. This file will be also loaded in single_column.php layout using this code `&#x3C;?php $this->getThemeElement("page/html/head",$__forward); ?>`. Then, the other file that we will create at app/view/front/page/footer.php and add the following code:</p>
  <CodeSnippet src="4.0/tutorial/static-page/9" />

  <h3>Static page example for Blog controller</h3>
  <p>Earlier you set up a controller for blog with 2 methods inside of that. Now, we are going to create a view for the blog main page first at app/view/front/blog/home.php and add the following code:</p>
  <CodeSnippet src="4.0/tutorial/static-page/10" />

  <p>Then we will create another file at app/view/front/blog/detail.php and add the following code:</p>
  <CodeSnippet src="4.0/tutorial/static-page/11" />

  <h2>Trying our Code</h2>
  <p>Assuming the Seme Framework was running using XAMPP and installed at c:\xampp\htdocs\seme_framework. So, your URL will be http://localhost/seme_framework. Now, Try to open http://localhost/seme_framework/blog in the web browser. If you see the web page like what we create before, then you have completely finished this tutorial.</p>

  <h2>Troubleshooting</h2>
  <p>Question: I see not found page, what should I do?</p>
  <p>Answer: Please check you base_url configuration at app/config/development.php. Make sure, the base url are exactly same with the installed directory and the development environment. For example, on this case we using XAMPP as development environment then Seme Framework is installed at c:\xampp\htdocs\seme_framework. So, the base_url should be `http://localhost/seme_framework`.</p>


  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/tutorial/quick-start/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Tutorial: Get Data
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/tutorial/introduction" class="btn">
        Uri Routing
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Tutorial: Create Static Page',
  description: 'Learn more how to creating a static page using Seme Framework 4.'
}
</script>
