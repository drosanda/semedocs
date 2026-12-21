<template>
  <h1 class="">View Method</h1>
  <p>
    The <code>view</code> method is used to load a <code>view</code> file and display it directly in the browser.
  </p>

  <h2>General Form</h2>
  <p>
    The following is the general form of the <code>view</code> method of the <DocLink to="/4.0/controller/#SENE_Controller" target="_blank">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/view/1" />
  <h3>Parameters</h3>
  <p>
    This method has 1 required parameter, $file_location.
  </p>
  <h4>$file_location</h4>
  <p>
    The value of <code>$file_location</code> is a string that refers to the location of the view file inside the <code>app/view</code> directory.
    This value does not need the <code>.php</code> suffix.
  </p>

  <h4>$data</h4>
  <p>
    The value of <code>$data</code> can be an <code>array of array</code> that is passed from the controller into the view.
    The <code>array keys</code> of this parameter are split into regular variables when called in the view.
  </p>

  <h2>Example</h2>
  <p>
    The following is an example of using the <code>view</code> method.
  </p>
  <CodeSnippet src="4.0/controller/view/2" />

  <h3>Example of the View File</h3>
  <p>
    The following is an example of the contents of the <code>app/view/contoh.php</code> file.
    From this example we can see how the array keys of the <code>$data</code> parameter are split into regular variables.
  </p>
  <CodeSnippet src="4.0/controller/view/3" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/settitle/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Set Title
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/cli" class="btn">
        CLI
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'View Method',
  description: 'Learn how to use the view method of the SENE_Controller class in Seme Framework 4.'
}
</script>
