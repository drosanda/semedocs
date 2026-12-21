<template>
  <h1 class="">From Method</h1>
  <p>
    <b>From</b> method is part of <DocLink to="/3.2/database/query-builder">Query Builder <i class="fa fa-window-restore"></i></DocLink> for selecting table with its alias.
    This method support chaining method.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>from</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="3.2/model/from/1" />
  <h3>Parameters</h3>
  <p>This method has 1 required parameter and 1 optional parameter.</p>

  <h4>$table_name</h4>
  <p>
    The <code>$table_name</code> value can contain string that refer to table name.
  </p>

  <h4>$alias</h4>
  <p>
    The <code>$alias</code> value can contain about string that aliased the value of <b>$table_name</b>.
    This value are required if using the <DocLink to="/3.2/model/join/">Join Method <i class="fa fa-external-link"></i></DocLink>.
  </p>

  <h2>Example</h2>
  <p>
    Here is the example for <code>from</code> in a model class.
  </p>
  <CodeSnippet src="3.2/model/from/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/3.2/model/exec/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Exec Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/3.2/model/get_first/" class="btn">
        Get First Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'From Method',
  description: 'Learn about from method in $db property on SENE_Model class for Seme Framework 3.2.5.'
}
</script>
