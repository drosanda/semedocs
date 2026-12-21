<template>
  <h1 class="">Union Limit Method</h1>
  <p>
    The <code>union_limit</code> method is part of Query Builder for limiting query result by executing <code>LIMIT [A],[B]</code> SQL command.
    This method also suitable for creating pagination with datatables pagination.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>union_limit</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model" target="_blank">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="3.2/model/union_limit/1" />

  <h3>Parameters</h3>
  <p>This method has 2 required parameters.</p>

  <h4>$a</h4>
  <p>
    The <code>$a</code> value can be zero or positive integer for specifying the offset of the first row to be returned.
  </p>
  <h4>$b</h4>
  <p>
    The <b>$b</b> value can be zero or positive integer for specifying the maximum number of rows to be returned.
  </p>

  <h2>Example</h2>
  <p>On this example will show limiting the result query by using <code>union_limit</code> method in a model class.</p>
  <CodeSnippet src="3.2/model/union_limit/2" />
</template>

<script>
export const meta = {
  title: 'Union Limit Method',
  description: 'Learn more about limit method from $db property on SENE_Model class for Seme Framework 3.2.5.'
}
</script>
