<template>
          <h1 class="">Core Class</h1>
          <p>
            Seme Framework has ability for extending default class model or controller using Core Class.
            This core class does not refer to Seme Framework main core codes, but this is only a name for a class that extending from default one.
          </p>

          <h2>When do I use this?</h2>
          <p>
            Use this feature when you need globally available methods for each class, e.g. controller class.
          </p>

          <h2>Enable the Core Class</h2>
          <p>
            For enabling the core class, simply edit the Seme Framework Configuration files and then put the class controller file(s) inside <code>app/core</code>.
          </p>

          <h3>Editing the Configuration</h3>
          <p>
            Lets say, the prefix of core class is <code>ji_</code> and then the core controller class is <code>controller</code> and the model class is <code>model</code>.
          </p>
          <CodeSnippet src="4.0/core/index/1" />

          <h3>The <code>JI_Controller.php</code> file</h3>
          <p>
            On this example, we will add <code>__json_out</code> method to <code>JI_Controller</code> class.
            Do not forget to add <code>__construct</code> method and <code>index</code> method, because they are required from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> abstract class.
          </p>
          <CodeSnippet src="4.0/core/index/2" />

          <h3>The <code>JI_Model.php</code> file</h3>
          <p>
            And then the source codes of <code>JI_Model.php</code> file.
          </p>
          <CodeSnippet src="4.0/core/index/3" />

  <div class="nav-bottom">
      <div class="nav-bottom-left">
        <DocLink to="/4.0/cli/" class="btn">
          <i class="fa fa-chevron-left"></i>
          CLI
        </DocLink>
      </div>
      <div class="nav-bottom-right">
        <DocLink to="/4.0/core/controller/" class="btn">
          Core: Controller
          <i class="fa fa-chevron-right"></i>
        </DocLink>
      </div>
    </div>
</template>

<script>
export const meta = {
  title: 'Core Class',
  description: 'Learn more about using Core Class in Seme Framework 4.'
}
</script>
