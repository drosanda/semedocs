<template>
  <h1 class="">Group By Method</h1>
  <p>
    The <code>group_by</code> method is part of <code>Query Builder</code> method for grouping result set by running <code>GROUP BY</code> SQL command.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>group_by</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/group_by/1" />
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
  <CodeSnippet src="4.0/model/group_by/2" />


  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/get/" class="btn">
        <i class="fa fa-chevron-left"></i>
        get Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/insert_batch/" class="btn">
        insert_batch Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Group By Method',
  description: 'Learn about group_by method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
