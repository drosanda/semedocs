<template>
              <h1 class="">Load Method</h1>
              <p>
                The <code>load</code> method is used to call a model file or a library file while in the Controller context. This method also allows to instantiate the called file into an object. By default, the name of the instantiated object will be the same as the file name in lowercase. You can also replace the object name with the desired name or give it an alias.
              </p>

              <h3>Basic Usage</h3>
              <p>
                Here is the basic usage <code>load</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
              </p>
              <CodeSnippet src="4.0/controller/load/1" />

              <h3>Parameters</h3>
              <p>
                This method has 1 required parameter and 2 optional parameters.
              </p>
              <h4>$filename_location</h4>
              <p>
                The <code>$model_filename</code> value can be contain a string of model filename.
                File location always relatives to <code>app/model</code> directory.
                So, if we have a model class under <code>app/model/api/hello_model.php</code>
                We have to fill the first parameter with extra suffix path, like <code>api/hello_model</code>.
              </p>

              <h4>$alias</h4>
              <p>
                The alias name of the object that has been called into the controller.
                If given an empty string, it will use the file name without the <code>.php</code> suffix as the object name.
              </p>

              <h3>$load_type</h3>
              <p>
                The type of call from the file to be called is "model", "lib" or "". If the string is empty, it will call the library but without instantiating it into an object.
              </p>

              <h2>Example</h2>
              <p>
                On this example, will show the implementation of <code>load</code> method without an alias.
              </p>
              <CodeSnippet src="4.0/controller/load/2" />

              <h3>With Alias</h3>
              <p>
                On this example, will show the implementation of <code>load</code> method using alias.
              </p>
              <CodeSnippet src="4.0/controller/load/3" />
              <div class="message is-success">
                <div class="message-body">
                  <p><b>Tips</b></p>
                  <p>If you confused how to fill the alias name, you can get from first letter of each class name.</p>
                  <p>example, <code>app/model/api/hello_detail_model2.php</code> and then the alias will be <code>hdm2</code>.</p>
                </div>
              </div>

              <h3>Inside a Directory</h3>
              <p>
                On this example, will show the implementation of <code>load</code> method loading a model inside a directory and without an alias.
              </p>
              <CodeSnippet src="4.0/controller/load/4" />

              <div class="message is-warning">
                <div class="message-body">
                  <p><b>Caution</b></p>
                  <p>While loading the model from sub directory, the path prefix will not instantiate as object model name.</p>
                  <p>So, be careful for choosing the naming class model or alias.</p>
                  <p>If necessary, you can duplicate a model class to avoid conflict with extra suffix with number.</p>
                  <p>example, <code>app/model/api/hello_model2.php</code> and then the class name <code>Hello_Model2</code>.</p>
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/controller/lib/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Lib Method
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/loadcss/" class="btn">
              loadCss Method
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Load Method',
  description: 'Learn more about load method from SENE_Controller class for Seme Framework 4'
}
</script>
