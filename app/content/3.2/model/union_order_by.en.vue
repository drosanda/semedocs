<template>
  <h1 class="">Union Order By Method</h1>
  <p>The <code>union_order_by</code> method is part of database class builder for sorting result query.</p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>union_order_by</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model" target="_blank">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="3.2/model/union_order_by/1" />
  <h3>Parameters</h3>
  <p>This method has 2 required parameters.</p>
  <h4>$column_name</h4>
  <p>The <b>$column_name</b> value can be filled by column name or function string.</p>
  <h4>$sort_direction</h4>
  <p>The <b>$sort_direction</b> value can be string like:</p>
    <ul>
      <li><code>asc</code> for ascending or,</li>
      <li><code>desc</code> for descending</li>
    </ul>

  <h2>Example</h2>
  <p>
    For example we assumed want to retrieve newest articles from blog table.
  </p>
  <CodeSnippet src="3.2/model/union_order_by/2" />
</template>

<script>
export const meta = {
  title: 'Union Order By Method',
  description: 'Learn more about union_order_by method from $db property on SENE_Model class for Seme Framework 3.2.5.'
}
</script>
