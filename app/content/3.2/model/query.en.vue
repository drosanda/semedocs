<template>
  <h1 class="">Query Method</h1>
  <p>
    The <code>query</code> method is used for getting the result from a completed SQL command.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>query</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="3.2/model/query/1" />

  <h3>Parameters</h3>
  <p>This method has 1 required parameter.</p>

  <h4>$sql</h4>
  <p>The <b>$sql</b> value can be a completed single command of <code>SQL</code>.</p>

  <h2>Example</h2>
  <p>
    Here is the example for <code>query</code> method in a model class.
  </p>
  <CodeSnippet src="3.2/model/query/2" />
</template>

<script>
export const meta = {
  title: 'Query Method',
  description: 'Learn query method from $db property on SENE_Model class for Seme Framework version 3.2'
}
</script>
