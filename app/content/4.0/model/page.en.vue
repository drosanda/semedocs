<template>
  <h1 class="">Page Method</h1>
  <p>The <code>page</code> method is part of database class builder for limiting query result.</p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>page</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model" target="_blank">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/page/1" />

  <h3>Parameters</h3>
  <p>This method has 2 required parameters.</p>

  <h3>$page</h3>
  <p>The <code>$page</code> value is for determine the current page of specified pagesize.</p>

  <h3>$pagesize</h3>
  <p>The <code>$pagesize</code> the maximum result row count per page.</p>

  <h2>Example</h2>
  <p>On this example will show limiting the result query by using <code>page</code> method in model class.</p>
  <CodeSnippet src="4.0/model/page/2" />

  <div class="message is-info">
    <div class="message-body">
      <p><b>Page method v.s. Limit Method</b></p>
      <p>Page method used for limiting by page and page size.</p>
      <p>Limit method used for limiting data by MySQL traditional limit method.</p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/order_by/" class="btn">
        <i class="fa fa-chevron-left"></i>
        order_by Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/query/" class="btn">
        query Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Page Method',
  description: 'Learn more about page method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
