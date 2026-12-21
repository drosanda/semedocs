<template>
              <h1 class="">Between Method</h1>
              <p>
                Between is a method of the DB object in the model class to be used as a <strong>Query Builder</strong>.
                The purpose of this method is to filter data that is compatible with the BETWEEN command in SQL.
              </p>

              <h2>Basic Usage</h2>
              <p>
                Here is the basic usage of <code>between</code> method is from <code>SENE_Model</code> class.
              </p>

              <CodeSnippet src="4.0/model/between/1" />

              <h3>Parameters</h3>
              <p>
                The <code>between</code> method has 3 required parameters: <b>$column_name</b>, <b>$value_from</b>, and <b>$value_to</b>.
              </p>

              <h4>$column_name</h4>
              <p>
                The <code>$column_name</code> is the name of the column used to filter data from the table.
                This parameter value is automatically escaped.
              </p>

              <h4>$value_from</h4>
              <p>
                The <code>$value_from</code> is the start value of the range to be matched against <code>$column_name</code>.
              </p>

              <h4>$value_to</h4>
              <p>
                The <code>$value_to</code> is the end value of the range to be matched against <code>$column_name</code>.
              </p>

              <h2>Example</h2>
              <p>
                Here is the basic example that used in a model class.
              </p>

              <CodeSnippet src="4.0/model/between/2" />



              <div class="message is-info">
                 <div class="message-body">
                   <p><b>Tips</b></p>
                   <p>
                     This method can be chained with other <b>Query Builder</b> methods, because it returns the same object value (<em>return object</em>) as <code>$this->db</code> in the class Model.
                   </p>
                 </div>
               </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model" class="btn">
            <i class="fa fa-chevron-left"></i>
              Model
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/composite_create/" class="btn">
              composite_create
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Between Method',
  description: 'Learn more about between method from SENE_Model on Seme Framework 4.'
}
</script>
