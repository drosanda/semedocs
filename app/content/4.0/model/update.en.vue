<template>
  <h1 class="">Update Method</h1>
  <p>
    The <code>update</code> is part of Query Builder method for executing SQL <code>UPDATE</code> command.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>update</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/update/1" />
  <h3>Parameters</h3>
  <p>
    This method has 2 required parameters and 1 optional parameter.
  </p>

  <h4>$table_name</h4>
  <p>
    The <code>$table_name</code> refers to the name of the table to which the data is to be updated.
  </p>

  <h4>$data_update</h4>
  <p>The <code>$data_update</code> value can contain key value pair in array and automatically <code>escaped</code>.
    The key refer to column name of the table and the value refer to value that will be inserted.
    This value supported MySQL built-in functions and values, such as:</p>
    <ul>
      <li><code>NOW()</code></li>
      <li><code>NULL</code></li>
    </ul>

  <h4>$is_debug</h4>
  <p>
    The <code>$is_debug</code> parameter is a marker (<em>flag</em>) to enable <i>debug</i> mode.
    The value of this parameter can be filled with <code>int 1</code> to enable debug mode and display the query to be processed.
    Fill it with another value to not enable debug mode.
    In debug mode, there will be no query execution process to the database system.
  </p>

  <h2>Example usage</h2>
  <p>
    Here is the source code examples for a model using <code>update</code> method.
  </p>
  <CodeSnippet src="4.0/model/update/2" />

  <h3>Controller class example</h3>
  <p>And then this is controller class example using the model class example</p>
  <CodeSnippet src="4.0/model/update/3" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/update_as/" class="btn">
        <i class="fa fa-chevron-left"></i>
        update_as method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/where_as/" class="btn">
        where_as method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Update Method',
  description: 'Learn update method from $db property on SENE_Model class for Seme Framework 4'
}
</script>
