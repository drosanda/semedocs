<template>
              <h1 class="">Delete Method</h1>
              <p>
                The <code>delete</code> method is a part of the <code>query builder</code> which is useful for deleting data in a table by execute <code>DELETE</code> SQL command.
              </p>

              <h2>Basic Usage</h2>
              <p>
                Here is the basic usage <code>delete</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
              </p>
              <CodeSnippet src="4.0/model/delete/1" />

              <h3>Parameters</h3>
              <p>This method has 1 required parameter and 1 optional parameter.</p>

              <h4>$table_name</h4>
              <p>The name of table that will be deleted.</p>

              <h4>$is_debug</h4>
              <p>
                The <code>$is_debug</code> parameter is a marker (<em>flag</em>) to enable <i>debug</i> mode.
                The value of this parameter can be filled with <code>int 1</code> to enable debug mode and display the query to be processed.
                Fill it with another value to not enable debug mode.
                In debug mode, there will be no query execution process to the database system.
              </p>

              <h2>Example Usage</h2>
              <p>Here is the examples using <code>delete</code> method on blog_model.php file</p>
              <CodeSnippet src="4.0/model/delete/2" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/composite_create/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Composite Create method
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/esc/" class="btn">
              Escape method
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Delete Method',
  description: 'Learn about delete method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
