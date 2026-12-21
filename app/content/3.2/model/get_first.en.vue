<template>
  <h1 class="">Get First Method</h1>
  <p>
    The <code>get_first</code> method is a part of the <DocLink to="/3.2/database/query-builder">query builder</DocLink> which is useful for pulling <u>single</u> results from the query builder that has been compiled.
    This method will only return maximum <b>1 row</b> result.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>get_first</code> method from <code>$db</code> property on <DocLink to="/3.2/model/#SENE_Model" target="_blank">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>

  <CodeSnippet src="3.2/model/get_first/1" />
  <h3>Parameters</h3>
  <p>
    This method has 2 optional parameters.
  </p>

  <h4>$result_type</h4>
  <p>
    The value of the <code>$result_type</code> parameter to determine the output of the get method.
    Fill with <code>string &#x22;array&#x22;</code> to return the result value with data type <i>array of array</i>.
    While the contents of other values to return values with data type <i>array of objects</i>.
  </p>
  <h4>$is_debug</h4>
  <p>
    The <code>$is_debug</code> parameter is a marker (<em>flag</em>) to enable <i>debug</i> mode.
    The value of this parameter can be filled with <code>int 1</code> to enable debug mode and display the query to be processed.
    Fill it with another value to not enable debug mode.
    In debug mode, there will be no query execution process to the database system.
  </p>

  <h2>Example</h2>
  <p>
    Here is the example for <code>get_first</code> in a model class.
  </p>
  <CodeSnippet src="3.2/model/get_first/2" />

  <h3>SQL Result</h3>
  <p>
    The following is the SQL command that generated from <code>D_Blog_Model</code> class methods.
  </p>
  <CodeSnippet src="3.2/model/get_first/3" />
</template>

<script>
export const meta = {
  title: 'Get First Method',
  description: 'Learn about get_first method from $db property on SENE_Model class for Seme Framework version 3.2.5.'
}
</script>
