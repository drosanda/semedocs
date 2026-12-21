<template>
  <h1 class="">How to Display QR Code</h1>
  <p>
    QR Code, or Quick Response Code, is a type of 2D matrix barcode that can store information in a visual format.
    QR Codes are commonly used to store various types of data such as website URLs, Wi-Fi credentials, digital payments, app links, and more.
    Using a QR Code is very simple, just use your phones camera or a QR code scanner app to scan it, and the embedded information will be displayed automatically.
    Below is a guide on how to display a QR Code.
  </p>
  <h2>Create a Controller</h2>
  <p>
    This time, we will generate a QR code for company authorization. As an example, create a new file in the folder
    <code>app/controller/admin/company/masterdata.php</code>. Then, Write this code into a file <code>masterdata.php</code> and save it.
    Make sure to save the code in a file that suits your needs, it doesn't have to be the same as the example provided.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/1" />

  <h2>Create a API Controller</h2>
  <p>
    Then, create a file within the API to store the required logic. Create a file in the folder
    <code>app/controller/api_admin/company/masterdata.php</code>. And write this code into a file <code>masterdata.php</code> and save it.
    Make sure to save the code in a file that suits your needs, it doesn't have to be the same as the example provided.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/2" />

  <h2>Add the code to JI_Controller</h2>
  <p>
    Since the authorization function in the API file uses the <code>json_out2</code> method, which means <code>json_out2</code> is used
    to send data in JSON format as a response from the API, we need to include that code in the <code>JI_Controller</code>. 
    Save the code below to <code>app/core/ji_controller.php</code>.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/3" />

  <p>
    Add this code below after the code <code>class JI_Controller extends \SENE_Controller</code>.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/4" />

  <h2>Create a Model</h2>
  <p>
    Now we will create a model that used to store, retrieve, and display data. We will create two models,
    one for admin and one for API. First, create a file in <code>app/model/admin/a_company_model.php</code>.
    Keep in mind that the file naming and storage location must be adjusted according to your own needs.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/5" />
  <p>
    Next, crete a file into <code>app/model/api_admin/a_company_model.php</code>.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/6" />

  <h2>Create a View</h2>
  <p>
    The next step is to create a view that will be divided into three parts, the files is <code>home.php</code>,
    <code>home_modal.php</code>, and <code>home_bottom.php</code>. First, create the file inside <code>app/view/admin/company/masterdata/home.php</code>.
    Always ensure that you save the code in a file that suits your needs; it doesn't have to be the same as the provided example.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/7" />

  <p>
    Then secondly, crate a file inside <code>app/view/admin/company/masterdata/home_modal.php</code>.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/8" />

  <p>
    Third, create a file inside <code>app/view/admin/company/masterdata/home_bottom.php</code>.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/9" />

  <p>
    Last, create a file inside the folder <code>kero/lib/seme_qrcode.php</code> and download Composer to include and display the QR code. 
    You can download it using the following link <a href="https://getcomposer.org/download/">composer <i class="fa fa-external-link"></i></a>. 
    Also, don't forget to create the <code>media/company</code> folder as specified by the code <code>public $media = 'media/company/';</code> below.
  </p>
  <CodeSnippet src="4.0/tutorial/qrcode/10" />

  <p> 
    The result of the above steps will be as shown in the  <i>screenshot</i> below.
  </p>
  <div class="" style="padding: 7%;">
    <img width="1000" height="675" src="/img/tutorial/qrcode-en.png" style="box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -webkit-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72); -moz-box-shadow: 3px 4px 33px -9px rgba(0,0,0,0.72);" />
  </div>
</template>

<script>
export const meta = {
  title: 'How to Display QR Code',
  description: 'Short tutorial on how to display a QR code',
  name: 'Seme Framework 4 Tutorial'
}
</script>
