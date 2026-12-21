<template>
  <h1 class="">Database Quick Start</h1>
  <p>The following page contains example code showing how the database class is used. For complete details please read the individual pages describing each function.</p>

  <h2>Initializing the Database Class</h2>
  <p>The following code loads and initializes the database class based on your <DocLink to="/3.2/configuration/database">configuration</DocLink> settings. Here the steps:</p>
  <ol>
    <li>Edit and change your database connection in <b>app/config/database.php</b>.</li>
    <li>Extend the SENE_Model class in your model.</li>
    <li>Execute the parent constructor in your model constructor.</li>
  </ol>
  <p>Example:</p>
  <CodeSnippet src="3.2/database/quick-start/1" />
  <hr>
  <h2>Get Table Result</h2>
  <p>To obtain data from table, you can simply use manual query or query builder. Here is the example</p>
  <CodeSnippet src="3.2/database/quick-start/2" />
  <p>The get method will return the array of object from table_name using query builder style. But getRawSQL get the array of object through raw SQL query.</p>
  <hr>

  <h2>Insert Data to Table</h2>
  <p>Adding data to table simply using query builder style or raw query style</p>
  <CodeSnippet src="3.2/database/quick-start/3" />
  <p>All method will return integer more than 0 if executed properly and will return 0 or FALSE if failed. This method also return the last inserted ID to column. So you can expand your implementation future.</p>
  <hr>

  <h2>Update Data on Table</h2>
  <p>To change data on table simply using query builder style or raw query style</p>
  <CodeSnippet src="3.2/database/quick-start/4" />
  <p>All method will return integer more than 0 if executed properly and will return 0 or FALSE if failed.</p>
  <hr>

  <h2>Delete Data on Table</h2>
  <p>To delete data on table simply using query builder style or raw query style</p>
  <CodeSnippet src="3.2/database/quick-start/5" />
  <p>All method will return integer more than 0 if executed properly and will return 0 or FALSE if failed.</p>
  <hr>
</template>

<script>
export const meta = {
  title: 'Quick Start',
  description: 'Learn more about quick start database Reference on Seme Framework 3.2.5.'
}
</script>
