<template>
              <h1 class="">Theme</h1>
              <p>
                Theme is a set of files and directories that contain view for serving completed webpage interface.
                Seme Framework support theme creation by separating the view into 2 different parts, the reusable view component(s) and specific view component(s).
              </p>

              <h2 class="">The Specific View Component(s)</h2>
              <p>
                The Specific View Component(s) is the view component that only show up for a specific page.
                This specific View component(s) on Seme Framework usually separated by Controller class name and its method.
                Also this specific component will separated again by its content like specific content for Main HTML Content, JavaScript, and Additional HTML Content.
              </p>
              <h3 id="specific_js">Specific view Component for Javascript Content</h3>
              <p>
                In the seme framework, each specific JavaScript file will be stored in a view file ending in <code>_bottom.php</code>.
                Example for <code>Product</code> class controller and <code>detail</code> method, so the special view file for the javascript is <code>product/detail/home_bottom.php</code>.
              </p>
              <h3>Example</h3>
              <p>
                Here is the files and directories example for specific view component.
              </p>
              <CodeSnippet src="4.0/view/theme/1" />

              <h2 class="">The Reusable View Component(s)</h2>
              <p>
                The reusable component(s) is the view component(s) that always included on each view, such as inside head tag, navigation bar, side menu, footer, and many more.
              </p>

              <h2 class="">Requirement</h2>
              <p>
                There is some requirements for building a theme in Seme Framework.
                Seme Framework requires a directory for a theme that will created inside <code>app/view</code> and its directory name will be repesented as theme name.
              </p>

              <h3>File and Directory Structure Requirement</h3>
              <p>
                And then Seme Framework theme requires a directory named <code>page</code>, a <code>layout file</code> inside page directory, <code>script.json</code> file, and <code>theme.json</code> file.
                For more detailed information you can see the directory structure ilustration below.
              </p>
            <CodeSnippet src="4.0/view/theme/2" />

            <h4>Theme Directory Name Rules</h4>
            <p>
              A theme required a directory inside <code>app/view</code>. The directory name represent the theme name.
              The theme name should in lowercase, and after that the number character can be followed. Only use underscore for special character.
            </p>

            <h4>The Layout File</h4>
            <p>
              Layout file is main file for the reusable component. The location of layout file is under <code>page</code> directory inside theme directory.
              This layout file can be loaded by using <DocLink to="/4.0/controller/loadlayout/">loadLayout()</DocLink> method from SENE_Controller class.
            </p>
            <p>
              Here is the example codes for a layout file named <code>col-1.php</code> file.
            </p>
            <CodeSnippet src="4.0/view/theme/3" />

            <h4>theme.json File</h4>
            <p>
              The theme.json file contain about css links tags to use in inside head tag.
              This file are processed by <DocLink to="/4.0/controller/constructor/">SENE_Controller class constructor</DocLink> and outputed by <DocLink to="/4.0/controller/getadditional/">getAdditional()</DocLink>.
            </p>

            <h5>theme.json JSON Example</h5>
            <p>
              Here is the example codes for theme.json file using <b>json object</b>, this method only supported from Seme Framework 4.0.2 above.
            </p>
            <CodeSnippet src="4.0/view/theme/4" />

            <h4>script.json File</h4>
            <p>
              The script.json file contain about script tags for javascript source file.
              This file are processed by <DocLink to="/4.0/controller/constructor/">SENE_Controller class constructor</DocLink> and outputed by <DocLink to="/4.0/controller/getjsfooter/">getJsFooter()</DocLink>.
            </p>

            <h5>script.json Example</h5>
            <p>
              Here is the example codes for script.json file using <b>json object</b>,
              This method only supported from Seme Framework 4.0.2 above.
            </p>
            <CodeSnippet src="4.0/view/theme/5" />

            <h4>Using <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> Keyword</h4>
            <p>
              Both of theme.json and script json, support <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> keyword for replacing value from Seme Framework configuration.
            </p>

  <div class="nav-bottom">
        <div class="nav-bottom-left">
          <DocLink to="/4.0/view/" class="btn">
            <i class="fa fa-chevron-left"></i>
            View
          </DocLink>
        </div>
        <div class="nav-bottom-right">
          <DocLink to="/4.0/view/layout/" class="btn">
            View: Layout
            <i class="fa fa-chevron-right"></i>
          </DocLink>
        </div>
      </div>
</template>

<script>
export const meta = {
  title: 'Theme',
  description: 'Learn how to create a theme using Seme Framework 4.'
}
</script>
