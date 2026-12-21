<template>
              <h1 class="">The Model Class</h1>
              <p>
                Model is a class contain about communication from framework to database.
                Model is a bridge for data that can be fetch or push to database from controller.
                The method of model can only executed from controller class.
              </p>

              <CodeSnippet src="4.0/model/index/1" />

              <h2>Composition</h2>
              <p>Model contain about class name which is match with its file name. Filename only use lower case, but there is no restriction on class name for using uppercase or camel case. Method only Extended by Sene_Model or extending from core model that extend sene_model before. Same as controller, class model have to re-executed their parent constructor using <code>parent::__construct();</code> to get all functional of model.</p>
              <h3>Naming Standard</h3>
              <p>Actually this not a requirement, but Seme Framework has recommendation for naming model. Model on Seme Framework located at <code>app/model/</code> you create your new file model inside that folder. But, if you have bigger apps you can start considering separated model inside folder. Seme Framework recommend the folder splitted by Major Use for creating folder, such as Front stand for frontend, admin stands for admin page, api stands for API development etc.</p>
              <p>Different from directory name, Seme Framework suggest give name of model like exactly table name in your working database fill it with suffix model for avoiding colision with controller class name. Here is the example scheme.</p>
              <CodeSnippet src="4.0/model/index/2" />


              <h2 id="SENE_Model">SENE_Model Class</h2>
              <p>
                SENE_Model class is a base class that has publicious functions (methods) in it for communication purposes with database systems for web-based application development using the Seme Framework.
                There are many methods and properties already available in this SENE_Model class.
              </p>

              <h3 id="SENE_Model_sinopsis">Class Synopsis</h3>
              <p>
                The following is a class synopsis for SENE_Model class.
              </p>

              <CodeSnippet src="4.0/model/index/3" />

              <h3 id="properti_db">$db Property</h3>
              <p>
                The <code>$db</code> property of the SENE_Model class contains properties and methods for interacting with the system database.
                The purpose of this class property is to generate <code>SQL</code> code that is suitable for a particular database system without the need to memorize <code>SQL</code> code.
                In this property there is also a collection of methods to perform the Query Builder process.
              </p>

              <h2 id="query_builder">Using Query Builder</h2>
              <p>Seme Framework model allowed you to use our query builder method that can help reuse your code in for another model. So, you can simply use copy-paste and change the <code>$table</code> properties of your class model. Here is the example:</p>

              <CodeSnippet src="4.0/model/index/4" />

              <h3>Debug Query</h3>
              <p>Seme Framework has debugging feature (<strong>flag</strong>) on each Query Builder methods.</p>
              <ul>
                <li>$this-&#x3E;db-&#x3E;get(&#x27;object&#x27;,<code>1</code>)</li>
                <li>$this-&#x3E;db-&#x3E;get_first(&#x27;object&#x27;,<code>1</code>)</li>
                <li>$this-&#x3E;db-&#x3E;insert($this-&#x3E;table,$di,0,<code>1</code>)</li>
                <li>$this-&#x3E;db-&#x3E;update($this-&#x3E;table,<code>1</code>);</li>
                <li>$this-&#x3E;db-&#x3E;delete($this-&#x3E;table,<code>1</code>);</li>
              </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/globals/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Globals
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/model/select/" class="btn">
              Model::select
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'The Model Class',
  description: 'Learn more about the model class for Seme Framework 4.'
}
</script>
