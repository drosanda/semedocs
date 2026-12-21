<template>
              <h1 class="">Esc Method</h1>
              <p>
                The <code>sene_mysqli_engine::esc</code> is used to escape and return string or array values, making them suitable for use in SQL queries. This ensures that user input and other data are properly sanitized before being inserted into a database. This method is part of Query Method builder. 

                All input value that passed to this will added <a href="https://en.wikipedia.org/wiki/Escape_character" target="_blank">escape character <i class="fa fa-external-link"></i></a> by executing PHP MySQLi::<a href="https://www.php.net/manual /en/mysqli.real-escape-string.php" target="_blank">real_escape_string <i class="fa fa-external-link"></i></a>.
              </p>

              <h2>Basic Usage</h2>
              <p>
                Here is the basic usage <code>esc</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
              </p>
              <CodeSnippet src="4.0/model/esc/1" />

              <h3>Parameters</h3>
              <p>
                This method only required 1 parameter
              </p>

              <h4>$value</h4>
              <p>
                Can contain <code>int</code> or <code>string</code> to be <code>escaped</code>.
              </p>

              <h2>Example</h2>
              <p>
                Here is the example for esc method on <code>d_order_model.php</code> file.
              </p>
              <CodeSnippet src="4.0/model/esc/2" />

              <h3>SQL Result</h3>
              <p>
                The following is the SQL command that generated from <code>D_Order_Model</code> class methods.
              </p>
              <CodeSnippet src="4.0/model/esc/3" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/delete/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Delete Method
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/exec/" class="btn">
              Exec Method
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Esc Method',
  description: 'Learn about esc method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
