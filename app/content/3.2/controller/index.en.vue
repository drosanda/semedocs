<template>
  <h1 class="">The Controller</h1>
  <p>
    Controller is a class that inherited from <DocLink to="/3.2/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> and its derivatives*.
    Also, controller has another requirements before it can used by Seme Framework.
  </p>
  <p>Before going further, we have to find out the condition for Seme Framework to meet its controller requirements.</p>

  <h2>Requirements</h2>
  <p>The following are the conditions when you want to use the Controller class correctly so that it can run properly:</p>

  <h3>Location</h3>
  <p>
    All Controller classes are stored in the <code>app/controller</code> directory.
  </p>

  <h3>Class Inheritance</h3>
  <p>
    The controller class must be <code>extends</code> from <DocLink to="/3.2/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
    But, If using <code>* core controller</code>  as parent class, the core controller class must be <code>extends</code> from <DocLink to="/3.2/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>

  <h3>Naming Rules</h3>
  <p>
    The naming of the controller file name and controller class name can only be started by a letter, then followed by letters and or numbers, and/or an underscore.
    The class name and file name must be identical but may not be uppercase or lowercase (not case sensitive)
  </p>
  <h4>Filename Extension</h4>
  <p>
    The controller class file name must be in lower case and the filename suffix is <code>.php</code>.
  </p>

  <h3>Defaults</h3>
  <p>
    The default name of class controller is <code>Home</code>.
    And then, the default method name of class controller is <code>index</code>.
    This default will be used as <em>fallback</em> if URI Request was empty.
  </p>

  <h2>How It Work</h2>
  <p>
    Seme Framework will be loaded a controller by URI request. Typically there is a one-to-one relationship between an URL string and its corresponding controller class/method. The segments in an URI normally follow this pattern:
  </p>
  <CodeSnippet src="3.2/controller/index/1" />
  <p>
    Or if using directory:
  </p>
  <CodeSnippet src="3.2/controller/index/2" />
  <p>
    Seme Framework will only load controller with filename and its class name are matched.
    But, Seme Framework has support for URI Controller Remapping.
  </p>

  <h3>The Notfound</h3>
  <p>
    Error 404 or Notfound is a special controller which serves as fallback if the controller has notfound while the controller requirements is not met.
  </p>

  <h2>Error 5xx</h2>
  <p>
    The error 500 or another 5xx codes, ussualy caused by mismatched class name with filename.
    However, this condition can also be caused by an error on source code.
  </p>

  <h2>Code Example</h2>
  <p>
    Lets say, you have extracted Seme Framework on <code>D:\XAMPP\htdocs\seme_framework</code>
  </p>
  <p>So, if you accessing the <code>http://localhost/seme_framework</code> the Seme Framework will load <code>home.php</code> controller inside <code>app/controller</code>.</p>
  <div class="message is-info">
    <div class="message-body">
      <p>Class <b>home</b> on (<b>app/controller/home.php</b>) file is the default access controller from each URI even in the sub directory.</p>
    </div>
  </div>
  <p>Here is the basic example for a controller structure.</p>
  <CodeSnippet src="3.2/controller/index/3" />
  <p>
    Inside controller directory, can contain a directory (folder) or file. But, the directory tree level only support 2 level. So, be wise using the directory structure.
  </p>

  <h3>Another Example</h3>
  <p>
    How if we accessing <code>http://localhost/seme_framework/blog</code> ?
    The answer is, Seme Framework will load controller blog.php as long as the controller requirements is fulfilled.
  </p>

  <h2 id="SENE_Controller">SENE_Controller</h2>
  <p>The SENE_Controller class is basic class for creating controller which contain properties and methods that are required for using Seme Framework properly.</p>

  <h3>Basic Usage</h3>
  <p>Here is some basic usage for creating controller</p>

  <h4>Default Controller</h4>
  <p>Here is the default source code of controller.</p>

  <CodeSnippet src="3.2/controller/index/4" />

  <h4>Notfound Controller</h4>
  <p>Here is the default source code for notfound controller.</p>

  <CodeSnippet src="3.2/controller/index/5" />

  <div class="message is-danger">
    <div class="message-body">
      <p><b>Caution</b></p>
      <p>There is necessary to add header information on notfound class, because Seme Framework do not provided Error 404 automatically.</p>
    </div>
  </div>

  <h2>Access Methods</h2>
  <p>Seme Framework supported access method for public and private declaration.</p>
  <h3>Private Properties and Methods</h3>
  <p>Seme Framework allows your method in Private or in Protected mode. The Private or Protected mode cannot be executed through URI request. Or you can use double underscore (__) means as Private properties or methods.</p>

  <CodeSnippet src="3.2/controller/index/6" />
  <div class="message is-info">
    <div class="message-body">
      <p>The private method or private properties on Seme Framework are always prefixed with double underscore.</p>
    </div>
  </div>
  <div class="message is-success">
    <div class="message-body">
      <p>The private method is inaccessible from URI request.</p>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'The Controller',
  description: 'Learn more about controller class of Seme Framework version 3.2.5 through this documentation.'
}
</script>
