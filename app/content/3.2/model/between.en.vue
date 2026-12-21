<template>
  <h1 class="">Between Method</h1>
  <p>
    Between is a method of the DB object in the model class to be used as a <DocLink to="/3.2/database/query-builder">Query Builder <i class="fa fa-window-restore"></i></DocLink>.
    The purpose of this method is to filter data that is compatible with the BETWEEN command in SQL.
  </p>

  <CodeSnippet src="3.2/model/between/1" />

  <h2>Parameters</h2>
  <p>The between method has 3 required parameters: <b>column name</b>, <b>start value</b>, and <b>end value</b>.</p>
  <CodeSnippet src="3.2/model/between/2" />

  <h3>COLUMN_NAME</h3>
  <p>Column name required for filtering data from table. The columname should exist on selected table. This method has automatically escaped.</p>
  <h3>VALUE_FROM</h3>
  <p>The start value of the range to be matched against COLUMN_NAME.</p>
  <h3>VALUE_TO</h3>
  <p>The end value of the range to be matched against COLUMN_NAME.</p>

  <div class="message is-info">
    <div class="message-body">
      <p><b>Tips</b></p>
      <p>
        This method can be chained with other <b>Query Builder</b> methods, because it returns the same object value (<em>return object</em>) as <code>$this->db</code> in the class Model.
      </p>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Between Method',
  description: 'Learn about between method on $db property on SENE_Model class for Seme Framework 3.2.5.'
}
</script>
