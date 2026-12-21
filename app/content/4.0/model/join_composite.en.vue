<template>
  <h1 class="">Join Composite Method</h1>
  <p>
    <b>join_composite</b> method purpose is for joining the table with multiple <b>primary key</b> condition.
    This method are suitable by combining with <DocLink to="/4.0/model/composite_create/">composite_create</DocLink> method.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage of join_composite method.
  </p>

  <CodeSnippet src="4.0/model/join_composite/1" />

  <h3>Parameters</h3>
  <p>join_composite method has 4 required parameters and will returned dbObject</p>

  <h4>$TABLE_NAME</h4>
  <p>The table for joined with current table.</p>

  <h4>$TABLE_NAME_ALIAS</h4>
  <p>The alias table for joined with current table.</p>

  <h4 id="compositeObject">Array of Join Composite Object</h4>
  <p>Value required from array of object can be obtained from composite_create method.</p>

  <h4>JOIN_TYPE</h4>
  <p>JOIN_TYPE value. Default empty string. Value consist of inner, outer, left, right.</p>

  <div class="message is-info">
    <div class="message-body">
      <p>This method available from Seme Framework version &#x3E;= 3.2.1</p>
    </div>
  </div>

  <h2>Sample Usage</h2>
  <p>
    Here is the example usage from join_composite method on d_sales_model.php file.
  </p>
  <CodeSnippet src="4.0/model/join_composite/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/insert/" class="btn">
        <i class="fa fa-chevron-left"></i>
        insert Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/join/" class="btn">
        join Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Join Composite Method',
  description: 'Learn more about join_composite method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
