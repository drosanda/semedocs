<template>
  <h1 class="">Group By Method</h1>
  <p>
    The <code>group_by</code> method is part of <DocLink to="/3.2/database/query-builder">Query Builder <i class="fa fa-window-restore"></i></DocLink> method for grouping result set by running <code>GROUP BY</code> SQL command.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>group_by</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="3.2/model/group_by/1" />
  <h3>Parameters</h3>
  <p>
    This method has 1 required one parameter.
  </p>

  <h3>$expression</h3>
  <p>The <b>$expression</b> value can be single column name or can be SQL Function that compatible with <code>GROUP BY</code> command.</p>

  <h2>Example</h2>
  <p>
    Here is the source code implementation of <code>group_by</code> method in a model class.
  </p>
  <CodeSnippet src="3.2/model/group_by/2" />
</template>

<script>
export const meta = {
  title: 'Group By Method',
  description: 'Learn about group_by method from $db property on SENE_Model class for Seme Framework version 3.2.x.'
}
</script>
