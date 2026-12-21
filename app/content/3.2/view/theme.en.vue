<template>
    <h1 class="">Theme</h1>
    <p>
      Seme Framework support theme creation by separating the view into 2 different view parts, the reusable view component(s) and specific view component(s).
    </p>

    <h2 class="">The Reusable Component(s)</h2>
    <p>
      The reusable component(s) is the view component(s) that always included on each view, such as inside head tag, navigation bar, side menu, footer, and many more.
    </p>

    <h2 class="">The Specific Component(s)</h2>
    <p>
      The Specific Component(s) is the view component that only show up for a specific page. This specific component(s) on Seme Framework usually separated by Controller class name and its method.
    </p>

    <h2 class="">How It Works</h2>
    <p>
      The view template on Seme Framework will be related to a directory name inside <code>app/view</code>.
      The reusable component(s) will be placed inside theme directory under <code>page/html</code> directory.
      The specific component(s) will be placed inside theme directory, the directory name will be represented the controller name, and then the method will be a file name inside the same directory.
    </p>

    <h3>Basic File and Directory Structure</h3>
    <p>
      Seme Framework requires a directory for a theme name.
      And then Seme Framework theme requires a layout file, script.json file, and theme.json file.
      For more detailed information you can see the directory structure ilustration below.
    </p>
  <CodeSnippet src="3.2/view/theme/1" />

  <h4>Theme Directory</h4>
  <p>
    A directory inside <code>app/view</code> that represent the theme name.
    The directory theme name always in lowercase, only use underscore for special character.
  </p>

  <h4>The Layout File</h4>
  <p>
    Layout file is main file for the reusable component. The location of layout file is under <code>page</code> directory inside theme directory.
    This layout file can be loaded by using <DocLink to="/3.2/controller/loadlayout/">loadLayout()</DocLink> method from SENE_Controller class.
  </p>
  <p>
    Here is the example codes for a layout file named <code>col-1.php</code> file.
  </p>
  <CodeSnippet src="3.2/view/theme/2" />

  <h4>theme.json File</h4>
  <p>
    The theme.json file contain about css links tags to use in inside head tag.
    This file are processed by SENE_Controller class constructor and outputed by <DocLink to="/3.2/controller/getadditional/">getAdditional()</DocLink>.
  </p>

  <h5>theme.json JSON String Example</h5>
  <p>
    Here is the example codes for theme.json file using <b>json string</b>.
  </p>
  <CodeSnippet src="3.2/view/theme/3" />

  <h5>theme.json JSON Object Example</h5>
  <p>
    Here is the example codes for theme.json file using <b>json object</b>.
  </p>
  <p>
    This method only supported from Seme Framework 4.0.2 above.
  </p>
  <CodeSnippet src="3.2/view/theme/4" />

  <h4>script.json File</h4>
  <p>
    The script.json file contain about script tags for javascript source file.
    This file are processed by SENE_Controller class constructor and outputed by getJsFooter().
  </p>

  <h5>script.json JSON String Example</h5>
  <p>
    Here is the example codes for script.json file using <b>json string</b>.
  </p>
  <CodeSnippet src="3.2/view/theme/5" />

  <h5>script.json JSON Object Example</h5>
  <p>
    Here is the example codes for script.json file using <b>json object</b>.
  </p>
  <p>
    This method only supported from Seme Framework 4.0.2 above.
  </p>
  <CodeSnippet src="3.2/view/theme/6" />

  <h4>Using <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> Keyword</h4>
  <p>
    Both of theme.json and script json, support <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> keyword for replacing value from Seme Framework configuration.
  </p>
</template>

<script>
export const meta = {
  title: 'Theme',
  description: 'Learn how to create a theme using Seme Framework 3.2.5.'
}
</script>
