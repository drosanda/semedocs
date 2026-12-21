<template>
  <h1 class="">Union Select Method</h1>
  <p>The <code>union_select</code> method select column from create Union Query Builder with its aliases.</p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>union_select</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/union_select/1" />
  <h3>Parameters</h3>
  <p>Update method has 2 required parameters and 1 optional parameter.</p>
  <h4>$col_name</h4>
  <p>The <code>$col_name</code> value can be a single column name or can be filled with wildcard "*", or can be filled with MySQL function.</p>
  <h4>$alias</h4>
  <p>The <code>$alias</code> value can be a string that represent the selected column.</p>

  <h2>Example</h2>
  <p>For the example we assumed want to select a colum in a table with <code>union_select</code> method.</p>
  <CodeSnippet src="4.0/model/union_select/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/union_order_by/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Union Get Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/update_as/" class="btn">
        Update AS Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Union Select Method',
  description: 'Learn union_select method from $db property on SENE_Model class for Seme Framework 4'
}
</script>
