<template>
  <h1 class="">Composite Create Method</h1>
  <p>
    The <code>composite_create</code> method purpose is for generating key pair array for a parameter value in <DocLink to="/4.0/model/join_composite/#compositeObject">join_composite <i class="fa fa-window-restore"></i></DocLink> method.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>composite_create</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/composite_create/1" />

  <h3>Parameters</h3>
  <p>The <code>composite_create</code> method has 3 required parameters and returns the current object (<code>$this->db</code>), which carries the key pair for <code>join_composite</code>.</p>

  <h4>$table1_column</h4>
  <p>Column name for first table.</p>

  <h4>$operator</h4>
  <p>Can contain a relational operator, such as:</p>
    <ul>
      <li><code>=</code></li>
      <li><code>&#x3C;&#x3E;</code></li>
    </ul>

  <h4>$table2_column</h4>
  <p>Column name for second table.</p>

  <div class="message is-info">
    <div class="message-body">
      <p>This method available from Seme Framework version &#x3E;= 3.2.1</p>
    </div>
  </div>

  <h2>Examples</h2>
  <p>
    Here is the example usage for using composite_create method.
  </p>
  <CodeSnippet src="4.0/model/composite_create/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/between/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Between method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/delete/" class="btn">
        Delete method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Composite Create Method',
  description: 'Learn more about composite_create method on SENE_Model class Seme Framework 4.'
}
</script>
