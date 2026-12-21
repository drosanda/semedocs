<template>
  <h1 class="">Union Group By Method</h1>
  <p>
    The <code>union_group_by</code> method is part of query builder method for grouping result set by running <code>Union Group By</code> SQL command.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>union_group_by</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="3.2/model/union_group_by/1" />
  <h3>Parameters</h3>
  <p>
    This method has 1 required one parameter.
  </p>

  <h3>$expression</h3>
  <p>The <b>$expression</b> value can be single column name or can be SQL Function that compatible with <code>Union Group By</code> command.</p>

  <h2>Example</h2>
  <p>
    Here is the source code implementation of <code>union_group_by</code> method in a model class.
  </p>
  <CodeSnippet src="3.2/model/union_group_by/2" />
</template>

<script>
export const meta = {
  title: 'Union Group By Method',
  description: 'Learn about union_group_by method from $db property on SENE_Model class for Seme Framework 3.2.5.'
}
</script>
