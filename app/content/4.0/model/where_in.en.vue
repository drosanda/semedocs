<template>
  <h1 class="">Where in Method</h1>
  <p>The <code>where_in</code> method is part of database class builder for filtering data compatible with WHERE IN Clause on SQL. This method support chained as well.</p>
  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>where_in</code> method from <code>$db</code> property on <code>SENE_Model</code> class.
  </p>
  <CodeSnippet src="4.0/model/where_in/1" />
  <h3>Parameters</h3>
  <p>
    This method has 2 required parameters.
  </p>
  <h4>$column_name</h4>
  <p>
    The <code>$column_name</code> value can be column name of table or full qualitfied name.
  </p>
  <h4>$array_selector</h4>
  <p>
    The <code>$array_selector</code> value can be an array contains the value for filtering data.
  </p>
  <h4>$is_not</h4>
  <p>
    The <code>$is_not</code> for <code>where not in</code> operation if value is equal 1.
  </p>

  <h2>Example</h2>
  <p>
    Here is the examples using <code>where_in</code> method in a model class.
  </p>
  <CodeSnippet src="4.0/model/where_in/2" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/where_as/" class="btn">
        <i class="fa fa-chevron-left"></i>
        where as method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/where/" class="btn">
        where method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Where in method',
  description: 'Learn where_in method from $db property on SENE_Model class for Seme Framework 4'
}
</script>
