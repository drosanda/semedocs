<template>
  <h1 class="">sene_model Class</h1>
  <p>
    The <code>sene_model</code> is an abstract class serves as a foundation for creating database models in the Seme Framework. It provides a basic structure for interacting with databases, including loading the database engine configuration and providing methods for encrypting and decrypting strings.
  </p>

  <h2>Class Synopsis</h2>

  <CodeSnippet src="4.0/core/sene_model-class/1" />

  <h2>Constructor</h2>
  <p>
    The <code>sene_model::__construct()</code> initializes the object by setting the directories and config variables to the global $SEMEDIR and $SEMECFG arrays, respectively. It then calls the <code>loadEngine()</code> method to load the database engine configuration.
  </p>
  <ul>
      <li>Parameters: None</li>
      <li>Returns: The SENE_Model instance itself ($this)</li>
    </ul>

  <h2>$db</h2>
  <p>
    The <code>$db</code> property is an instance of a database driver class, which is used to interact with the database. It is set by the <code>loadEngine()</code> method and can be accessed using the <code>$this->db syntax</code>. By default this will load the <code>SEMECFG['DB']['ENGINE']</code> setting from the configuration file. For now, the only supported engine is MySQLi (<code>sene_mysqli_engine</code> class).
  </p>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/core/model/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Core: Model
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/core/sene_mysqli_engine-class/" class="btn">
        sene_mysqli_engine class
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'SENE_Model Class',
  description: 'Learn more about the properties and method of SENE_Model class on Seme Framework 4.'
}
</script>
