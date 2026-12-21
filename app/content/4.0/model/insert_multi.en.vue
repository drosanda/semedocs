<template>
  <h1 class="">Insert Multi Method</h1>
  <p>
    The <code>insert_multi</code> method purpose is for inserting multiple rows data into a table.
    This method is part from <DocLink to="/4.0/model/#query_builder">Query Builder <i class="fa fa-window-restore"></i></DocLink> methods.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>insert_multi</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/insert_multi/1" />
  <h3>Parameters</h3>
  <p>
    This method has 2 required parameters and 1 optional parameter.
  </p>
  <h4>$table_name</h4>
  <p>
    The <code>$table_name</code> refers to the name of the table to which the data is to be inserted.
  </p>
  <h4>$data_inserts</h4>
  <p>The <code>$data_inserts</code> value can contain 2 dimension array.
    The first dimension array are the data sequencer. Each data sequencer contain an array with <code>key value pair</code>.
    The <code>array key</code> refer to column name of the table and the value refer to value that will be inserted.
    This value supported MySQL built-in functions and values, such as:</p>
    <ul>
      <li><code>NOW()</code></li>
      <li><code>NULL</code></li>
    </ul>

  <h2>Examples</h2>
  <p>
    This examples will show implementation <code>insert_multi</code> method on class model and then how to executing the method on controller class.
  </p>

  <h3>The Model Class Example</h3>
  <p>
    Here is the source code example for <code>Blog_Model</code> class.
  </p>
  <CodeSnippet src="4.0/model/insert_multi/2" />

  <h3>The Controller Class Example</h3>
  <p>
    Here is the source code for controller class example using <code>insert_multi</code> method.
  </p>
  <CodeSnippet src="4.0/model/insert_multi/3" />

  <h3>SQL Result</h3>
  <p>
    The following is the SQL command that generated from <code>Blog</code> controller while executing <code>insert_multi</code> method.
  </p>
  <CodeSnippet src="4.0/model/insert_multi/4" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/insert_batch/" class="btn">
        <i class="fa fa-chevron-left"></i>
        insert_batch Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/insert/" class="btn">
        insert Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Insert Multi Method',
  description: 'Learn more insert_multi method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
