<template>
  <h1 class="">Input Property</h1>
  <p>
    The <code>$input</code> property from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> is an object from <code>SENE_Input</code> class.
  </p>

  <h2 id="SENE_Input">SENE_Input</h2>
  <p>
    The <code>SENE_Input</code> class purpose is for handling <code>$_POST</code>, <code>$_GET</code>, and <code>$_REQUEST</code> input.
  </p>
  <h3>Class Synopsis</h3>
  <p>
    Here is the class synopsis of <code>SENE_Input</code>.
  </p>
  <CodeSnippet src="4.0/controller/input/1" />

  <h2 id="get">Get method</h2>
  <p>
    The <code>get</code> method purpose is to get value from <code>$_GET</code> array using its keyname.
    If the keyname value will return 0 as default value.
    Start from Seme Framework 4, the default value can be override in the second parameter.
  </p>
  <h3>Basic Usage</h3>
  <p>
    This is the basic usage <code>get</code> method from <DocLink to="/4.0/controller/input/#SENE_Input">$input <i class="fa fa-window-maximize"></i></DocLink> property on <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/input/2" />

  <h4>Parameters</h4>
  <p>
    This method has 2 parameter, there is <code>$keyname</code> and <code>$default_value</code>.
  </p>

  <h5>$keyname</h5>
  <p>
    This value must match with same key that represented in <code>$_GET[$keyname]</code> global variable.
  </p>

  <h5>$default_value</h5>
  <p>
    The default return value if the <code>$keyname</code> is not found. This parameter added from Seme Framework 4.
  </p>

  <h4 id="get_example">Example</h4>
  <p>Here is the example <code>get</code> method in a controller class.</p>
  <CodeSnippet src="4.0/controller/input/3" />

  <h2 id="post">Post Method</h2>
  <p>
    The <code>post</code> method purpose is to get value from <code>$_POST</code> array using its keyname.
    If the keyname value will return 0 as default value.
    Start from Seme Framework 4, the default value can be override in the second parameter.
  </p>

  <h3>Basic Usage</h3>
  <p>
    This is the basic usage <code>post</code> method from <DocLink to="/4.0/controller/input/#SENE_Input">$input <i class="fa fa-window-maximize"></i></DocLink> property on <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/input/4" />

  <h4>Parameters</h4>
  <p>
    This method has 2 parameter, there is <code>$keyname</code> and <code>$default_value</code>.
  </p>

  <h5>$keyname</h5>
  <p>
    This value must match with same key that represented in <code>$_POST[$keyname]</code> global variable.
  </p>

  <h5>$default_value</h5>
  <p>
    The default return value if the <code>$keyname</code> is not found. This parameter added from Seme Framework 4.
  </p>

  <h4 id="post_example">Example</h4>
  <p>Here is the example <code>post</code> method in a controller class.</p>
  <CodeSnippet src="4.0/controller/input/5" />

  <h5>HTML Form Example</h5>
  <p>
    here is the HTML form example for testing with controller example.
  </p>
  <CodeSnippet src="4.0/controller/input/6" />

  <h2>Request method</h2>
  <p>
    The <code>request</code> method purpose is to get value from <code>$_REQUEST</code> array using its keyname.
    If the keyname value will return 0 as default value.
    Start from Seme Framework 4, the default value can be override in the second parameter.
  </p>

  <h3>Basic Usage</h3>
  <p>
    This is the basic usage <code>request</code> method from <DocLink to="/4.0/controller/input/#SENE_Input">$input <i class="fa fa-window-maximize"></i></DocLink> property on <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/input/7" />

  <h4>Parameters</h4>
  <p>
    The request method has 2 parameter, there is <code>$keyname</code> and <code>$default_value</code>.
  </p>

  <h5>$keyname</h5>
  <p>
    This value must match with same key that represented in <code>$_REQUEST[$keyname]</code> global variable.
  </p>

  <h5>$default_value</h5>
  <p>
    The default return value if the <code>$keyname</code> is not found. This parameter added from Seme Framework 4.
  </p>

  <h4>Request Method Example</h4>
  <p>Here is the example <code>request</code> method in a controller class.</p>
  <CodeSnippet src="4.0/controller/input/8" />

  <h2>Handling File Upload</h2>
  <p>
    For handling <code>$_FILES</code> file upload you have to created it <b>manually</b> regarding to your application requirements.
  </p>

  <h3>Prerequisited</h3>
  <p>Before implementing the example, here is the list of prerequisited library:</p>
  <ul>
    <li>Library <DocLink to="/4.0/library/seme_log/">SEME_Log</DocLink>,</li>
    <li>Library <DocLink to="/4.0/library/wideimage/">WideImage</DocLink>,</li>
    <li>Directory <code>media/upload/</code> with write access permission.</li>
  </ul>
  <CodeSnippet src="4.0/controller/input/9" />

  <h3>Create private method for upload image</h3>
  <p>This is full example for upload image and then create thumbnail using <code>WideImage</code> for image resizer.</p>
  <CodeSnippet src="4.0/controller/input/10" />

  <h3>Example Implementation</h3>
  <p>
    Here is the example implementation of file upload using the private method.
    On this example, the <code>$keyname</code> value is <code>foto</code> also this $keyname value should be send by multipart/form-data on HTML form or API Request like <code>curl</code>.
  </p>

  <CodeSnippet src="4.0/controller/input/11" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/index_method/" class="btn">
        <i class="fa fa-chevron-left"></i>
        index Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/lib/" class="btn">
        Lib Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Input Property',
  description: 'Learn input property (SENE_Input) from SENE_Controller class on Seme Framework version 4'
}
</script>
