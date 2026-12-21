<template>
              <h1 class="">Update AS Method</h1>
              <p>
                The <code>update_as</code> method is like <DocLink to="/4.0/model/update">update method <i class="fa fa-window-restore"></i></DocLink> but with <b>unescaped</b> key value pair.
                This method suitable for updating column to column in a table or suitable for another advanced SQL <code>UPDATE</code> operation.
                This method is available from SEME Framework version 3.1.0.
              </p>

              <div class="message is-warning">
                <div class="message-body">
                  <p><b>Caution</b></p>
                  <p>
                    The <i>escape</i> method (<code>$this-&#x3E;db-&#x3E;esc(&#x27;VALUE&#x27;)</code>) maybe required for preventing <a href="https://en.wikipedia.org/wiki/SQL_injection" target="_blank">SQL injection <i class="fa fa-external-link"></i></a>.
                  </p>
                </div>
              </div>

              <h2>Basic Usage</h2>
              <p>
                Here is the basic usage <code>update_as</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
              </p>
              <CodeSnippet src="4.0/model/update_as/1" />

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

              <h2>Example</h2>
              <p>
                On this example, we want to update value a column named <code>revision_count</code> with it is own increment.
                Here is the examples usage <code>update_as</code> in a model class.
              </p>
              <CodeSnippet src="4.0/model/update_as/2" />

              <h3>Controller class example</h3>
              <p>And then this is controller class example using the model class example</p>
              <CodeSnippet src="4.0/model/update_as/3" />

              <h3>Generated SQL</h3>
              <p>
                Here is the generated SQL command from method <code>update_as</code>.
              </p>
              <CodeSnippet src="4.0/model/update_as/4" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/select" class="btn">
              <i class="fa fa-chevron-left"></i>
              Select Method
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/update" class="btn">
              Update Method
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Update AS Method',
  description: 'Learn update_as method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
