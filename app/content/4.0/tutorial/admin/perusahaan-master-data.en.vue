<template>
                <h1 class="">Company Master Data</h1>
                <p>
                  In this tutorial we will create the company master data.
                  We will use this company master data to manage company records.
                  We will also try to implement AJAX and DataTable on this data.
                </p>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="774" src="/img/tutorial/admin/home-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>
                <p>
                  To build it, we will go through the following steps:
                </p>
                <ol>
                  <li>Create the a_company table and its sample data</li>
                  <li>Create the a_company concern and model</li>
                  <li>Adjust JI_Controller for validation and API</li>
                  <li>Create the controllers for the API and the view</li>
                  <li>Create the views and HTML components for the datatable, the add and edit forms, and the detail page</li>
                  <li>Add it to the sidebar menu</li>
                </ol>
                <p>
                  The files that will be changed or newly created include:
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/1" />

                <h2 id="part1">Creating the a_company Table and Its Sample Data</h2>
                <p>
                  First, we will create a new table to store the <b>company master data</b>.
                  In this tutorial, the company data is stored in a table named <code>a_company</code>.
                  Make sure the database has been created and selected.
                  Then <i>copy and paste</i> the SQL code below and run it in <b>PhpMyAdmin</b> or directly as a <b>MySQL</b> <i>query</i> to create the table automatically.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/2" />

                <p>
                  After that, we will insert 2 sample company records. <i>Copy and paste</i> the SQL code below and run it in <b>PhpMyAdmin</b> or directly as a <b>MySQL</b> <i>query</i> to add the new company data.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/3" />

                <h2 id="part3">Creating the Concern and Model for <code>a_company</code></h2>
                <p>
                  After importing the <code>a_company</code> table into the database, it is time to create the <code>concern class</code> for the <code>a_company</code> table.
                  Create a new file at <code>app/model/a_company_concern.php</code>, then <i>copy and paste</i> the code below and save the file.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/4" />

                <h3>Creating the a_company Model for the API Admin PoV</h3>
                <p>
                  Now we will create the a_company model scoped to <code>api_admin</code> only.
                  This means this model will only be used under <code>controller/api_admin/</code>.
                  This is done so the code is easy to maintain when changes come later.
                  To do that, create a new file at <code>app/model/api_admin/a_company_model.php</code>,
                  then <i>copy and paste</i> the code below and save the file.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/5" />

                <h3>Creating the a_company Model for the Admin PoV</h3>
                <p>
                  After the API Admin PoV, we will create the one for Admin.
                  This model file will only be used in <code>controller/admin/</code>.
                  Create another new file at <code>app/model/admin/a_company_model.php</code>,
                  then <i>copy and paste</i> the code below and save the file.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/6" />

                <h2>Adjusting the Code in JI_Controller and JI_Model</h2>
                <p>
                  The JI_Controller class is the class extended by all controllers.
                  Therefore, if there are methods or functions that should be available in every controller class,
                  they must be defined here.
                </p>
                <p>
                  <b>Example</b>: A function to output JSON in the HTTP response for API purposes will always be needed by controllers in the API PoV.
                </p>
                <p>
                  Now change the code in <code>app/core/ji_controller.php</code> to look like this:
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/7" />

                <p>
                  Then change the file <code>app/core/ji_model.php</code> to look like this.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/8" />

                <h2>Creating the Controllers for the Company Master Data Page</h2>
                <p>
                  After adjusting the code in the core classes (JI_Controller and JI_Model), we will now create new files for
                  the company master data page.
                  This controller class has two <em>Points of View</em> (PoV): <code>API_Admin</code> and <code>Admin</code>.
                </p>

                <h3>Controller for the Admin PoV</h3>
                <p>
                  The admin version is only used to call the views. Let's create the file at <code>app/controller/admin/perusahaan/masterdata.php</code>,
                  and <em>copy</em> and <em>paste</em> the code below
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/9" />

                <h3>Controller for the API Admin PoV</h3>
                <p>
                  Next, we will create the <code>API_Admin</code> PoV.
                  In the API admin PoV, the controller acts as both <em>middleware</em> and <em>data source</em>.
                  Create the file at <code>app/controller/api_admin/perusahaan/masterdata.php</code>,
                  then <em>copy</em> and <em>paste</em> the code below
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/10" />

                <h2>Creating the HTML Components and Views for the Company Master Data Page</h2>
                <p>
                  Once the controllers are ready, it is time to create the HTML components such as buttons and so on, as well as
                  the company master data page itself along with the forms to add and edit data.
                </p>

                <h3>Creating the HTML Components</h3>
                <p>
                  The first component we will create is the filter button component.
                  Create a new file at <code>app/view/admin/page/component/filter_button.php</code>,
                  then <em>copy and paste</em> the code below
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/11" />

                <p>
                  Next is the save button component, which will be used by every form.
                  Create a new file at <code>app/view/admin/page/component/simpan_button.php</code>,
                  then <em>copy and paste</em> the code below
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/12" />

                <p>
                  Then we create the option list component for the company module only. The file is at <code>app/view/admin/perusahaan/masterdata/_option_utype.php</code>,
                  then <em>copy and paste</em> the code below
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/13" />

                <p>
                  Last is the save changes button component, which will be used by every form.
                  Create a new file at <code>app/view/admin/page/component/simpan_perubahan_button.php</code>,
                  then <em>copy and paste</em> the code below
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/14" />

                <h3>HTML View for Home in the Company Master Data</h3>
                <p>
                  After finishing the HTML components, we will now create the view used to display the
                  company master data in a table.
                  Not only that, on this page we will also add a filter by <em>keyword</em>
                  and a filter by <em>Flag</em>.
                </p>
                <p>There will be 3 files created for this page:</p>
                  <ol>
                    <li><code>home.php</code></li>
                    <li><code>home_modal.php</code></li>
                    <li><code>home_bottom.php</code></li>
                  </ol>
                <p>
                  Now let's create a new file at <code>app/view/admin/perusahaan/masterdata/home.php</code>,
                  and as usual, <em>copy and paste</em> the code below.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/15" />

                <p>
                  Next is the code for the modal view. This modal view file stores the modal (<em>Pop Up</em>) component with the options menu
                  shown when a data row in the DataTable is clicked.
                  Create a new file at <code>app/view/admin/perusahaan/masterdata/home_modal.php</code>,
                  Then <em>copy and paste</em> the code below.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/16" />

                <p>
                  Finally, we will write the JavaScript code so that the datatable is displayed and
                  its data can be fetched through the API.
                  The same goes for the filter functionality.
                  To do that, create a new file at <code>app/view/admin/perusahaan/masterdata/home_bottom.php</code>,
                  Then <em>copy and paste</em> the code below.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/17" />

                <h3>HTML View for the Add New Data Form in the Company Master Data</h3>
                <p>
                  Now we will create the HTML code to display the data input form on the Company Master Data page.
                </p>
                <p>There will be 3 files created for this page:</p>
                  <ol>
                    <li><code>baru.php</code></li>
                    <li><code>baru_modal.php</code></li>
                    <li><code>baru_bottom.php</code></li>
                  </ol>
                <p>
                  Now let's create a new file at <code>app/view/admin/perusahaan/masterdata/baru.php</code>,
                  and as usual, <em>copy and paste</em> the code below.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/18" />

                <p>
                  We do not use the modal file for now, so just create a new file at
                  <code>app/view/admin/perusahaan/masterdata/baru_modal.php</code>,
                  and leave it empty.
                </p>

                <p>
                  Finally, we will write the JavaScript code to save the data <em>asynchronously</em>
                  by taking advantage of JavaScript.
                  To do that, create a new file at <code>app/view/admin/perusahaan/masterdata/baru_bottom.php</code>,
                  Then <em>copy and paste</em> its content from the code below.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/19" />

                <h3>HTML View for the Edit Data Form in the Company Master Data</h3>
                <p>
                  Now we will create the HTML code to display the edit data form on the Company Master Data page.
                  Why do we separate the files for edit and add new data? So that when a change only concerns edit
                  or only add new, the HTML form is easy to maintain.
                </p>
                <p>There will be 3 files created for this page:</p>
                  <ol>
                    <li><code>edit.php</code></li>
                    <li><code>edit_modal.php</code></li>
                    <li><code>edit_bottom.php</code></li>
                  </ol>
                <p>
                  Now let's create a new file at <code>app/view/admin/perusahaan/masterdata/edit.php</code>,
                  and as usual, <em>copy and paste</em> the code below.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/20" />

                <p>
                  We do not use the modal file for now, so just create a new file at
                  <code>app/view/admin/perusahaan/masterdata/edit_modal.php</code>,
                  and leave it empty.
                </p>

                <p>
                  Finally, we will write the JavaScript code to fill in the default values from a data lookup based on the ID being edited.
                  Just like the JS on the add new page, here we also implement
                  AJAX to save the data.
                  Next, we only need to create a new file at <code>app/view/admin/perusahaan/masterdata/edit_bottom.php</code>,
                  Then <em>copy and paste</em> its content from the code below.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/21" />

                <h3>HTML View for the Data Detail in the Company Master Data</h3>
                <p>
                  Last, we will create the view for the data detail page of the Company Master Data.
                </p>
                <p>There will be 2 files created for this page:</p>
                  <ol>
                    <li><code>detail.php</code></li>
                    <li><code>detail_bottom.php</code></li>
                  </ol>
                <p>
                  Now let's create a new file at <code>app/view/admin/perusahaan/masterdata/detail.php</code>,
                  and as usual, <em>copy and paste</em> the code below.
                </p>

                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/22" />

                <p>
                  We do not use the bottom file for now, so just create a new file at
                  <code>app/view/admin/perusahaan/masterdata/detail_bottom.php</code>,
                  and leave it empty.
                </p>



                <h2>Adding the Company Master Data Module to the Menu</h2>
                <p>
                  Adding the Company Master Data module to the sidebar menu is very easy.
                  We only need to fill in the HTML list (&#x3C;li&#x3E;) and unordered list (&#x3C;ul&#x3E;) code along with the link in the list content.
                  It is a different story once we apply an <em>Authorization</em> method such as RBAC, ACL, or ABAC;
                  that will certainly be a challenge of its own.
                </p>

                <p>
                  Since we have not applied an <em>Authorization</em> method to our application yet,
                  edit the file <code>app/view/admin/page/html/sidebar.php</code> and make it look like this.
                </p>
                <CodeSnippet src="4.0/tutorial/admin/perusahaan-master-data/23" />

                <p>
                  When it is done, we can see a new menu named Company with a sub menu below it named Company Master Data.
                </p>

                <h2>Done...!</h2>
                <p>
                  To try the result of this tutorial, open <code>http://localhost/seme_framework/admin/logout</code> in your browser.
                  The login page should appear. Then log in using the username and password from the previous tutorial.
                  After that, <em>hover</em> over the sidebar menu (on the left) and the new menu will appear. Just click it.
                </p>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="769" src="/img/tutorial/admin/menu-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="773" src="/img/tutorial/admin/baru-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="773" src="/img/tutorial/admin/edit-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>

                <div class="" style="padding: 7%;">
                  <img width="1173" height="773" src="/img/tutorial/admin/detail-data-master-perusahaan.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
                </div>

  <div class="nav-bottom">
            <div class="nav-bottom-left">
              <DocLink to="/4.0/tutorial/admin/login/" class="btn">
                <i class="fa fa-chevron-left"></i>
                Tutorial: Admin Login
              </DocLink>
            </div>
            <div class="nav-bottom-right">
              <DocLink to="/4.0/tutorial/admin/introduction" class="btn">
                Tutorial: Admin Introduction
                <i class="fa fa-chevron-right"></i>
              </DocLink>
            </div>
          </div>
</template>

<script>
export const meta = {
  title: 'Company Module',
  description: 'This tutorial creates the Company Module on the admin page using Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
