<template>
  <h1 class="">Create CRUD and Downloading XLS</h1>
  <p>
    The Download XLS feature is used to download files with the <strong>.xls</strong> extension, commonly known as a spreadsheet (Excel) file. 
    The creation of this feature is intended to make it easier for users to retrieve processed data in Excel format.
  </p>

  <h2>Create a Controller</h2>
  <p>
    For example, we will create an XLS file for shipment data. First, create a new file inside <code>app/controller/laporan/pengiriman.php</code> 
    to build the Controller for the shipment data XLS. Then, write this code into the <code>pengiriman.php</code> file and save it. 
    Make sure to save the code in a file that suits your needs, it doesn't have to be the same as the provided example.
  </p>
  <CodeSnippet src="4.0/tutorial/xls-download-tutorial/1" />

  <h2>Create a Model</h2>
  <p>
    Now, we will create a model to manage data by converting program code into data that can be exported into an Excel file. 
    Additionally, the purpose of creating this model code is to establish and manage table relationships based on the data requirements for processing. 
    Create a file inside <code>app/model/d_kirim_model.php</code>. Then, write this code into the <code>d_kirim_model.php</code> file and save it. 
    Make sure to save the code in a file that suits your needs, it doesn't have to be the same as the provided example.
  </p>
  <CodeSnippet src="4.0/tutorial/xls-download-tutorial/2" />

  <h2>Create a View</h2>
  <p>
    Next, we will create a view to display the user interface (UI) to the users. In this code, the view will be created to display data based on the date range, 
    allowing users to download data according to the required date. Create a file inside <code>app/view/laporan/pengiriman/home.php</code>. 
    Then, write this code into the <code>home.php</code> file and save it. Make sure to save the code in a file that suits your needs, it doesn't have to be the same as the provided example.
  </p>
  <CodeSnippet src="4.0/tutorial/xls-download-tutorial/3" />

  <p>
    Next, create a file inside <code>app/view/laporan/pengiriman/home_bottom.php</code> to store the Javascript code. 
    This code is used to make the web page more interactive and dynamic. Write this code into the <code>home_bottom.php</code> file and save it. 
    Make sure to save the code in a file that suits your needs, it doesn't have to be the same as the provided example.
  </p>
  <CodeSnippet src="4.0/tutorial/xls-download-tutorial/4" />

  <p>
    Last, Finally, let's see the end result of the XLS download feature by testing it in Google Chrome or Firefox. 
    Does it match the result in the <i>screenshot</i> below or not.
  </p>
  <div class="" style="padding: 7%;">
    <img width="1372" height="675" src="/img/tutorial/download-xls.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
  </div>
</template>

<script>
export const meta = {
  title: 'Downloading XLS Tutorials',
  description: 'How to create a download XLS.',
  name: 'Seme Framework 4 Tutorial'
}
</script>
