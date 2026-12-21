<template>
  <h1 class="">Union Group By Method</h1>
  <p>
    The <code>union_group_by</code> method is part of query builder method for grouping result set by running <code>Union Group By</code> SQL command.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>union_group_by</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/union_group_by/1" />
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
  <CodeSnippet src="4.0/model/union_group_by/2" />


  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/union_get/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Union Get Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/union_limit/" class="btn">
        Union Limit Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Union Group By Method',
  description: 'Learn about union_group_by method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
