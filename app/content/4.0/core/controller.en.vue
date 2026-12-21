<template>
  <h1 class="">Core Controller</h1>
  <p>
    Core Controller class is the feature of Seme Framework that allowed <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> to be extended or customized like add some methods or some properties.
  </p>

  <h2>When do I use this?</h2>
  <p>
    Use this feature when you need globally available methods for each class, e.g. controller class.
  </p>

  <h2>Enable the Core Controller</h2>
  <p>
    For enabling the core class, simply edit the Seme Framework Configuration files and then put the class controller file inside <code>app/core</code>.
  </p>

  <h3>Editing the Configuration</h3>
  <p>
    Lets say, the prefix of core class is <code>ji_</code> and then the core controller class is <code>controller</code>.
  </p>
  <CodeSnippet src="4.0/core/controller/1" />

  <h3>The <code>JI_Controller.php</code> file</h3>
  <p>
    On this example, we will add <code>__json_out</code> method to <code>JI_Controller</code> class.
    Do not forget to add <code>__construct</code> method and <code>index</code> method, because they are required from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> abstract class.
    Save the file under <code>app/core/ji_controller.php</code>.
  </p>
  <CodeSnippet src="4.0/core/controller/2" />

  <h3>How to use</h3>
  <p>
    While creating controller class, extends the controller class from <code>JI_Controller</code> class, not with <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/core/controller/3" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/core/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Core
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/core/model/" class="btn">
        Core: Model
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Core Controller',
  description: 'Learn more about core controller that extends from SENE_Controller class on Seme Framework 4.'
}
</script>
