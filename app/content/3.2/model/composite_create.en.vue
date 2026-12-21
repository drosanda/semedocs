<template>
  <h1 class="">Composite Create Method</h1>
  <p>
    The <code>composite_create</code> method purpose is for generating key pair array for a parameter value in <DocLink to="/3.2/model/join_composite/#compositeObject">join_composite <i class="fa fa-window-restore"></i></DocLink> method.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>composite_create</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="3.2/model/composite_create/1" />

  <h3>Parameters</h3>
  <p>composite_create method has 3 required parameters and will returned join composite object</p>

  <h4>$TBL1_COLUMN_1</h4>
  <p>Column name for first table.</p>

  <h4>$OPERATOR</h4>
  <p>Can contain a relational operator, such as:</p>
    <ul>
      <li><code>=</code></li>
      <li><code>&#x3C;&#x3E;</code></li>
    </ul>

  <h4>$TBL2_COLUMN_1</h4>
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
  <CodeSnippet src="3.2/model/composite_create/2" />
</template>

<script>
export const meta = {
  title: 'Composite Create Method',
  description: 'Learn more about composite_create method on SENE_Model class Seme Framework version 3.2.x.'
}
</script>
