<template>
  <h1 class="">Limit Method</h1>
  <p>
    The <code>limit</code> method is part of Query Builder for limiting query result by executing <code>LIMIT [A],[B]</code> SQL command.
    This method also suitable for creating pagination with datatables pagination.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>limit</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model" target="_blank">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="3.2/model/limit/1" />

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
  <p>On this example will show limiting the result query by using <code>limit</code> method in a model class.</p>

  <CodeSnippet src="3.2/model/limit/2" />
  <h3>SQL Result</h3>
  <p>
    The following is the SQL command that generated from <code>D_Blog_Model</code> model methods.
  </p>
  <CodeSnippet src="3.2/model/limit/3" />

  <div class="message is-info">
    <div class="message-body">
      <p><b>Page method v.s. Limit Method</b></p>
      <p>Page method used for limiting by page and page size.</p>
      <p>Limit method used for limiting data by MySQL traditional limit method.</p>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Limit Method',
  description: 'Learn about limit method from $db property on SENE_Model class for Seme Framework 3.2.5.'
}
</script>
