<template>
  <h1 class="">Core Model</h1>
  <p>
    Core Model class is the feature of Seme Framework that allowed <code>SENE_Model</code> to be extended or customized like add some methods or some properties.
  </p>

  <h2>When do I use this?</h2>
  <p>
    Use this feature when you need globally available methods for each class, e.g. model class.
  </p>

  <h2>Enable the Core Model</h2>
  <p>
    For enabling the core class, simply edit the Seme Framework Configuration files and then put the class model file inside <code>app/core</code>.
  </p>

  <h3>Editing the Configuration</h3>
  <p>
    Lets say, the prefix of core class is <code>ji_</code> and then the core controller class is <code>model</code>.
  </p>
  <CodeSnippet src="4.0/core/model/1" />

  <h3>The <code>JI_Model.php</code> file</h3>
  <p>
    On this example, we will add protected <code>__encrypt</code> method to <code>JI_Model</code> class for achieving database column encryption.
    Also we have to add protected <code>__decrypt</code> method to <code>JI_Model</code> class for data decryption.
    Do not forget to add <code>__construct</code> method, because they are required from <code>SENE_Model</code> abstract class.
    Save the file under <code>app/core/ji_model.php</code>.
  </p>
  <CodeSnippet src="4.0/core/model/2" />

  <h3>How to use</h3>
  <p>
    While creating model class, extends the model class from <code>JI_Model</code> class, not with <code>SENE_Model</code> class.
  </p>
  <CodeSnippet src="4.0/core/model/3" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/core/controller/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Core: Controller
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/core/sene_model-class/" class="btn">
        sene_model Class
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Core Model',
  description: 'Learn more about core model that extends from SENE_Model class on Seme Framework 4.'
}
</script>
