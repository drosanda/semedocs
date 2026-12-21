<template>
              <h1 class="">View</h1>
              <p>By Default, Seme Framework loaded <code>app/view/front</code> directory as the default theme view.</p>
              <p>Seme Framework has supported creation of theme for creating structured view and layout.</p>
              <p>This theme also suitable for building small apps that need many themes in one framework.</p>
              <p>Although load view manually is still possible.</p>

              <h2>Loading the View Manually</h2>
              <p>For loading the view, you have to create a view file first and then load it into controller.</p>
              <p>Here is the example:</p>

              <h3>Create the View File</h3>
              <p>First create view file in <code>app/view/template.php</code> and fill it with this example html code.</p>
              <CodeSnippet src="4.0/view/index/1" />

              <p>After that, edit the home controller in <code>app/controller/home.php</code> change to this example.</p>
              <CodeSnippet src="4.0/view/index/2" />
              <p>
                Load the view file and render the web page by opened the controller file through uri browser.
                Assuming the <code>base_url</code> value is <code>localhost/seme_framework/</code>.
                So, we have to open the address from browser.
                And then open <code>localhost/seme_framework/</code> and see the view.
              </p>

              <h2>Passing values to View</h2>
              <p>
                Seme Framework has supported passing variable from controller to view. Since the framework only allowed 1 parameter data to pass, so we can use array for populating values.
              </p>

              <h3>Modify the View File</h3>
              <p>First modify the view file that we create before in <code>app/view/template.php</code> and fill it with this example code. We can change the title on html page by using this example code.</p>
              <CodeSnippet src="4.0/view/index/3" />

              <p>
                After that, edit the home controller in <code>app/controller/home.php</code> change to this example. We declare the <code>$data</code> variable as array, and then put all values you want to pass to <code>$data</code> variable with this array key.
              </p>
              <CodeSnippet src="4.0/view/index/4" />
              <p>In controller, array key of <code>$data</code> variable will be plain variable when in view mode. For example <code>$data['content']</code> will be <code>$content</code> if we want to echoing in view. Visit the web page by opened through browser and see what happened.</p>

              <h3>What if we pass the array values</h3>
              <p>We can pass any type of values such as array, array of object, integer, string, etc. But we must provide the way how to view of any type exactly is.</p>

              <h2>Theme and Layout</h2>
              <p>The theme is a directory that related between <code>app/view/[skin_name]</code> with <code>skin/[skin_name]</code>. In app/view/[skin_name] is the view that can be loaded by controller. But if you want put your CSS and JS related to skin, you can put in /skin/[skin_name]. The layout is a complete html file which is wrap the header code, content, and js.</p>

              <h3>Create Theme</h3>
              <p>Navigate to app/view create one folder name it <i>front</i>. And then create new file <code>themes.json</code> and <code>script.json</code>. themes.json contain array of string in JSON format will be loaded in head tag on layout. Same as themes.json, script.json contain about html script tag that loaded just before close body tag in layout. Leave it empty, because the framework only detect a folder in view which is contain script.json and theme.json. Here is the structure of Seme Framework Themes.</p>
              <CodeSnippet src="4.0/view/index/5" />

              <p>
                Create new folder <i>page</i> under <code>app/view/front</code> and then create layout file with php extension, name it <code>col-1.php</code>.
                Then use this code.
              </p>
              <div id="view_layout_example" class="macwindow">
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
                </div>
                <div class="maccontent">
                  <highlight-code lang="html">
                    &#x3C;!DOCTYPE html&#x3E;
                    &#x3C;html lang=&#x22;en&#x22;&#x3E;
                    &#x3C;head&#x3E;
                      &#x3C;?php $this-&#x3E;getThemeElement(&#x22;page/html/head&#x22;,$__forward); ?&#x3E;
                    &#x3C;/head&#x3E;
                    &#x3C;body&#x3E;
                      &#x3C;?php $this-&#x3E;getThemeElement(&#x27;page/html/topbar&#x27;,$__forward); ?&#x3E;
                      &#x3C;div class=&#x22;container&#x22;&#x3E;
                        &#x3C;div class=&#x22;row&#x22;&#x3E;
                          &#x3C;div class=&#x22;col-md-12&#x22;&#x3E;
                            &#x3C;?php $this-&#x3E;getThemeContent(); ?&#x3E;
                          &#x3C;/div&#x3E;
                        &#x3C;/div&#x3E;
                      &#x3C;/div&#x3E;
                      &#x3C;?php $this-&#x3E;getThemeElement(&#x27;page/html/footer&#x27;,$__forward); ?&#x3E;

                      &#x3C;?php $this-&#x3E;getJsFooter(); ?&#x3E;
                      &#x3C;script&#x3E;
                        &#x3C;?php $this-&#x3E;getJsContent(); ?&#x3E;
                        $(document).ready(function(e){
                        &#x3C;?php $this-&#x3E;getJsReady(); ?&#x3E;
                        });
                      &#x3C;/script&#x3E;
                    &#x3C;/body&#x3E;
                    &#x3C;/html&#x3E;
                  </highlight-code>
                </div>
              </div>
              <h3>Loading Layout</h3>
              <p>
                After theme is set, now start load themes in our controller.
              </p>
              <CodeSnippet src="4.0/view/index/6" />
              <p>
                Thats it.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/model/where" class="btn">
              <i class="fa fa-chevron-left"></i>
              Model where
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/variable" class="btn">
              Variable
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'View',
  description: 'Learn more about using View concept from Seme Framework 4'
}
</script>
