<template>
              <h1 class="">Exec Method</h1>
              <p>
                The <code>exec</code> method is used for executing raw SQL against the table.
              </p>

              <h2>Basic Usage</h2>
              <p>
                Here is the basic usage <code>exec</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
              </p>
              <CodeSnippet src="4.0/model/exec/1" />

              <h3>Parameters</h3>
              <p>This method has 1 required parameter.</p>

              <h4>$sql</h4>
              <p>The <b>$sql</b> value can be a completed single command of <code>SQL</code>.</p>

              <h2>Example</h2>
              <p>
                Here is the example for <code>exec</code> method in a model class.
              </p>
              <CodeSnippet src="4.0/model/exec/2" />


              <div class="message is-warning">
                <div class="message-body">
                  <p><b>Caution</b></p>
                  <p>This method only suitable for executing query that contains INSERT, UPDATE, DELETE, TRUNCATE, DROP, and another DDL operation.</p>
                  <p>Please use <DocLink to="/4.0/model/query/">Query Method<i class="fa fa-window-restore"></i></DocLink> for collecting the result from raw SQL.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/esc/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Esc method
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/from/" class="btn">
              From method
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Exec Method',
  description: 'Learn exec method from $db property on SENE_Model class for Seme Framework 4'
}
</script>
