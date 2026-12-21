<template>
  <h1 class="">Insert Method</h1>
  <p>
    Insert method is part of database class builder for inserting data into a table.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>insert</code> method from <code>$db</code> property on <code>SENE_Model</code> class.
  </p>
  <CodeSnippet src="4.0/model/insert/1" />

  <h3>Parameters</h3>
  <p>Insert method has 2 required parameters that is <b>$table_name</b> and <b>$data_insert</b> in key value format.</p>

  <h4>$table_name</h4>
  <p>
    The <code>$table_name</code> refers to the name of the table to which the data is to be inserted.
  </p>

  <h4>$data_insert</h4>
  <p>The <code>$data_insert</code> value can contain key value pair in array.
    The key refer to column name of the table and the value refer to value that will be inserted.
    This value supported MySQL built-in functions and values, such as:</p>
    <ul>
      <li><code>NOW()</code></li>
      <li><code>NULL</code></li>
    </ul>

  <h4>$mass_insert</h4>
  <p>
    The value of <code>$mass_insert</code> can contain values 1 and 0. If the value is equal to 1 (one), it is used to insert more than one row of data in one method call.
    For this method to work properly, the value of <code>$data_insert</code> must be of data type <code>array of array</code>.
    Where the first array contains a sequence or row sequence, with an automatic key.
    Meanwhile, for the contents of each row the array sequence contains a combination of array keys and values as in insert data in general.
  </p>

  <h4>$is_debug</h4>
  <p>
    The <code>$is_debug</code> parameter is a marker (<em>flag</em>) to enable <i>debug</i> mode.
    The value of this parameter can be filled with <code>int 1</code> to enable debug mode and display the query to be processed.
    Fill it with another value to not enable debug mode.
    In debug mode, there will be no query execution process to the database system.
  </p>

  <h2>Example usage</h2>
  <p>
    This examples will show implementation <code>insert</code> method on class model and then how to executing the method on controller class.
  </p>

  <h3>The Model Class Example</h3>
  <p>
    Here is the source code example for <code>Blog_Model</code> class.
  </p>
  <CodeSnippet src="4.0/model/insert/2" />

  <h3>The Controller Class Example</h3>
  <p>
    Here is the source code for controller class example using <code>insert</code> method.
  </p>
  <CodeSnippet src="4.0/model/insert/3" />

  <h3>SQL Result</h3>
  <p>
    The following is the SQL command that generated from <code>Blog</code> controller while executing <code>insert</code> method.
  </p>
  <CodeSnippet src="4.0/model/insert/4" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/insert_multi/" class="btn">
        <i class="fa fa-chevron-left"></i>
        insert_multi
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/join_composite/" class="btn">
        join_composite
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Insert Method',
  description: 'Learn more about insert method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
