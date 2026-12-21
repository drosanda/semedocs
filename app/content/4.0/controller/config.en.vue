<template>
  <h1 class="">Config Property</h1>
  <p>
    The <code>$config</code> property contains about object from selected Seme Framework file <DocLink to="/4.0/configuration/">configuration</DocLink>.
    While accessing this property, every variables that existing on configuration will be converted as object.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>$config</code> property method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/config/1" />

  <h4>$object_config_name</h4>
  <p>
    The value of <code>$object_config_name</code> value can be a string, object, or array depends on value that existing on configuration.
  </p>

  <h2>Examples</h2>
  <p>Here is the example usage config property in a controller file.</p>

  <CodeSnippet src="4.0/controller/config/2" />

  <h3>Get Current Configration File</h3>
  <p>
    Seme Framework allows 3 different configration there is development.php, staging.php, and production.php.
    If we want to know which setting is being used, we can do this by calling this <code>$config</code> property.
    Let's take a look at the sample code snippet in a controller class below.
  </p>

  <CodeSnippet src="4.0/controller/config/3" />


  <h3>Semevar Property</h3>
  <p>
    The <code>$this-&#x3E;config-&#x3E;semevar</code> property is an object of the <code>$semevar</code> variable in the Seme Framework settings file.
    This property is used to retrieve <em>hardcode</em> values for application development needs.
  </p>
  <p>
    In this example, we will see how to retrieve the <code>$semevar</code> value from the settings file into the <code>$this-&#x3E;config</code> property in a controller file.
    The following is an example of the contents of the <code>$semevar</code> array in the Seme Framework settings file.
  </p>

  <CodeSnippet src="4.0/controller/config/4" />
  <p>
    And then on controller, we can get the values from config through controller.
  </p>

  <CodeSnippet src="4.0/controller/config/5" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/cdn_url/" class="btn">
        <i class="fa fa-chevron-left"></i>
        cdn_url
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/constructor/" class="btn">
        Constructor
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Config Property',
  description: 'Learn more about config property from SENE_Controller class on Seme Framework version 4.'
}
</script>
