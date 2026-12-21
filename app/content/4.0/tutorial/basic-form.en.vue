<template>
              <h1 class="">Using HTML Forms and Processing Them</h1>
              <p>
                To process input in Seme Framework, you no longer need to use <code>$_POST</code>.
                Seme Framework provides a dedicated class to handle input.
              </p>

              <h2>Manual Processing (without Seme Framework)</h2>
              <p>
                For manual processing, PHP provides SUPERGLOBAL variables to handle form submissions,
                such as <code>$_POST</code>, <code>$_GET</code>, <code>$_FILES</code>, dan <code>$_REQUEST</code>.
              </p>
              <p>
                In this example we will create 2 files in the same directory: <code>index.php</code> and <code>proses.php</code>.
                For example, save both files in <code>D:/XAMPP/htdocs/cobaform</code>.
                See the following code for details.
              </p>
              <div class="macwindow">
                <div class="titlebar">
                  <div class="buttons">
                    <div class="close">
                      <a class="closebutton" href="#"><span><strong>x</strong></span></a>
                      <!-- close button link -->
                    </div>
                    <div class="minimize">
                      <a class="minimizebutton" href="#"><span><strong>&ndash;</strong></span></a>
                      <!-- minimize button link -->
                    </div>
                    <div class="zoom">
                      <a class="zoombutton" href="#"><span><strong>+</strong></span></a>
                      <!-- zoom button link -->
                    </div>
                  </div>
                  File index.php
                </div>
                <div class="maccontent">
                  <highlight-code lang="html">
                    &#x3C;form method=&#x22;post&#x22; action=&#x22;proses.php&#x22;&#x3E;
                      &#x3C;input type=&#x22;text&#x22; name=&#x22;nama&#x22; /&#x3E;
                      &#x3C;br&#x3E;
                      &#x3C;input type=&#x22;text&#x22; name=&#x22;alamat&#x22; /&#x3E;
                      &#x3C;br&#x3E;
                      &#x3C;select name=&#x22;gender&#x22;&#x3E;
                        &#x3C;option value=&#x22;1&#x22;&#x3E;Male&#x3C;/option&#x3E;
                        &#x3C;option value=&#x22;0&#x22;&#x3E;Female&#x3C;/option&#x3E;
                      &#x3C;/select&#x3E;
                      &#x3C;br&#x3E;
                      &#x3C;button type=&#x22;submit&#x22;&#x3E;Save&#x3C;/button&#x3E;
                    &#x3C;/form&#x3E;
                  </highlight-code>
                </div>
              </div>

              <div class="macwindow">
                <div class="titlebar">
                  <div class="buttons">
                    <div class="close">
                      <a class="closebutton" href="#"><span><strong>x</strong></span></a>
                      <!-- close button link -->
                    </div>
                    <div class="minimize">
                      <a class="minimizebutton" href="#"><span><strong>&ndash;</strong></span></a>
                      <!-- minimize button link -->
                    </div>
                    <div class="zoom">
                      <a class="zoombutton" href="#"><span><strong>+</strong></span></a>
                      <!-- zoom button link -->
                    </div>
                  </div>
                  File proses.php
                </div>
                <div class="maccontent">
                  <highlight-code lang="php">
                    &#x3C;?php
                    $nama = $_POST[&#x27;nama&#x27;];
                    $alamat = $_POST[&#x27;alamat&#x27;];
                    $gender = $_POST[&#x27;gender&#x27;];

                    echo &#x27;Name: &#x27;.$nama.&#x27; living at: &#x27;.$alamat.&#x27; gender: &#x27;;
                    if($gender == 1){
                      echo &#x27;male&#x27;;
                    }else{
                      echo &#x27;female&#x27;;
                    }
                  </highlight-code>
                </div>
              </div>
              <p>
                When you open the example through <code>localhost/cobaform/index.php</code>, fill in the form and click the save button, the process works fine.
                However, if you open <code>localhost/cobaform/proses.php</code> directly, it will cause an error because no <code>$_POST</code> values were sent.
              </p>

              <h3>Changing the manual code</h3>
              <p>
                To avoid the error when opening <code>localhost/cobaform/proses.php</code> directly, we have to add validation.
                Let's look at an example.
              </p>

              <div class="macwindow">
                <div class="titlebar">
                  <div class="buttons">
                    <div class="close">
                      <a class="closebutton" href="#"><span><strong>x</strong></span></a>
                      <!-- close button link -->
                    </div>
                    <div class="minimize">
                      <a class="minimizebutton" href="#"><span><strong>&ndash;</strong></span></a>
                      <!-- minimize button link -->
                    </div>
                    <div class="zoom">
                      <a class="zoombutton" href="#"><span><strong>+</strong></span></a>
                      <!-- zoom button link -->
                    </div>
                  </div>
                  File proses.php
                </div>
                <div class="maccontent">
                  <highlight-code lang="php">
                    &#x3C;?php
                    $nama = '-';
                    if(isset($_POST[&#x27;nama&#x27;])){
                      $nama = $_POST[&#x27;nama&#x27;];
                    }
                    $alamat = '-';
                    if(isset($_POST[&#x27;alamat&#x27;])){
                      $alamat = $_POST[&#x27;alamat&#x27;];
                    }
                    $gender = '-';
                    if(isset($_POST[&#x27;gender&#x27;])){
                      $gender = $_POST[&#x27;gender&#x27;];
                    }

                    echo &#x27;Name: &#x27;.$nama.&#x27; living at: &#x27;.$alamat.&#x27; gender: &#x27;;
                    if($gender == 1){
                      echo &#x27;male&#x27;;
                    }else{
                      echo &#x27;female&#x27;;
                    }
                  </highlight-code>
                </div>
              </div>
              <h2>Conclusion</h2>
              <p>
                PHP's built-in global variables must be validated before use.
                To handle input with Seme Framework, see the page <DocLink to="/4.0/controller/input/">Controller::input</DocLink>.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/basic-static/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Basic Static
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/" class="btn">
              Tutorial
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'HTML Form Basics',
  description: 'Let us understand the basic concept of HTML forms before using Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
