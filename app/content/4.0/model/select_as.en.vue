<template>
  <h1 class="">Select AS Method</h1>
  <p>The <code>select_as</code> method is part of Query Builder for selecting column data into a table with its aliases.</p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>select_as</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/select_as/1" />
  <h3>Parameters</h3>
  <p>Update method has 2 required parameters and 1 optional parameter.</p>
  <h4>$col_name</h4>
  <p>The <code>$col_name</code> value can be a single column name or can be filled with wildcard "*", or can be filled with MySQL function.</p>
  <h4>$alias</h4>
  <p>The <code>$alias</code> value can be a string that represent the selected column.</p>
  <h4>$is_esc</h4>
  <p>The <code>$is_esc</code> value can be a boolean, if 1 all value are escaped otherwise unescaped.</p>

  <h2>Example</h2>
  <p>For the example we assumed want to select a colum in a table with <code>select_as</code> method.</p>
  <CodeSnippet src="4.0/model/select_as/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/query/" class="btn">
        <i class="fa fa-chevron-left"></i>
        query Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/select/" class="btn">
        select Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Select AS Method',
  description: 'Learn select_as method from $db property on SENE_Model class for Seme Framework 4'
}
</script>
