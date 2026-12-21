<template>
              <h1 class="">Get Data</h1>
              <p>Get Data is most basic example to illustrate how framework getting data from database.</p>
              <p>Get data is part of CRUD method, called Retrieve. CRUD is shortname of Create Retrieve Update and Delete.</p>
              <p>In this tutorial you will learn about how to:</p>
              <ul>
                <li>Setup the database by creating the database and importing the SQL file.</li>
                <li>Check connection and configuration from framework.</li>
                <li>Create a model.</li>
                <li>Modify controller and view.</li>
              </ul>

              <h2>Prerequisites</h2>
              <p>For best result of this tutorial, you have to setup or installed the followings item:</p>
              <ul>
                <li>Running Apache and MySQL</li>
                <li>An IDE or Text Editor</li>
                <li>A Browser</li>
                <li><DocLink to="/4.0/tutorial/introduction/">Completed the first tutorial</DocLink></li>
              </ul>
              <p>Okay, lets get started!</p>

              <h2>Setup the database</h2>
              <p>Before we proceed to code with Seme Framework, we have to setup the database for working connection between Seme Framework and Database.</p>
              <h3>Create the database using PhpMyAdmin</h3>
              <p>PhpMyAdmin is web based database management interface.</p>
              <p>This tool allowed you to do almost anything to your MySQL or MariaDB powered database.</p>
              <p>If you have run the XAMPP, then you can open <code>http://localhost/phpmyadmin/</code>.</p>
              <p>You have to create a database, named <code>seme_framework</code>.</p>

              <img width="1086" height="694" alt="PMA DB Create" src="/img/tutorial/phpmyadmin-db-create.png" />

              <h3>Import the example database</h3>
              <p>After create a database, you have to import the database.</p>
              <p>We have already save some sql files in your <code>sql</code> directory.</p>
              <p>Before continuing the export process you have to select the database <code>seme_framework</code> which is you have created it before.</p>

              <p>Navigate to <code>export</code> and choose <code>seme_framework.sql</code> file in <code>sql</code> directory.</p>
              <img width="1486" height="1260" alt="PMA DB Import" src="/img/tutorial/phpmyadmin-db-import.png" />

              <p>After importing SQL, you can see new tables already added to database.</p>
              <img width="1862" height="984" alt="PMA DB table List" src="/img/tutorial/phpmyadmin-db-tables.png" />

              <h2>The Codes</h2>
              <p>After setup the database, its time for coding. First thing we have to recheck the configuration file located at <code>app/config/development.php</code>. Please make sure the database connection configuration is working.</p>

              <h3>Create Model</h3>
              <p>The model on MVC framework used for bridging framework and database table. And then if we have separated the model, the rates of reusability increased because a model can be used repeatedly multiple times on many controllers.</p>

              <p>Lets created new file named <code>a_apikey_model.php</code> for <b>table a_apikey</b> under <code>app/model/</code>, and then put this codes to your file.</p>

              <CodeSnippet src="4.0/tutorial/get-data/1" />

              <h3>Edit Controller</h3>
              <p>From the first tutorial, we have created a controller located at <code>app/controller/home.php</code>. For achieving this tutorial, we have to modified the codes.</p>
              <p>First, we have to load new file that we created before <code>a_apikey_model</code>. After that, we have to get the data and put into a variable named <code>$data[&#x27;aakm&#x27;]</code>.</p>

              <CodeSnippet src="4.0/tutorial/get-data/2" />

              <h3>Edit View</h3>
              <p>From the first tutorial, we have created view located at <code>app/view/front/home/home.php</code>. For achieving this tutorial, we have to modified the codes for viewing the data properly.</p>
              <p>First, we have to iterating the array of <code>$aakm</code> and put result on card type html.</p>

              <CodeSnippet src="4.0/tutorial/get-data/3" />

              <h2>Result</h2>
              <p>If you open the <code>http://localhost/seme_framework</code> and view same as screenshot before, so you are achieved this tutorial successfully.</p>
              <img width="888" height="782" alt="final result of this tutorial" src="/img/tutorial/chrome-crud-result.png" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Tutorial: Introduction
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/basic-api/" class="btn">
              Tutorial: Basic API
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Tutorial: Get Data',
  description: 'Learn more about obtaining data from model tutorial by Seme Framework 4 through this documentation.'
}
</script>
