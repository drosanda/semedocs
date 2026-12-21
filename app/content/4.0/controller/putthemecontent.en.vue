<template>
  <h1 class="">putThemeContent Method</h1>
  <p>
    The putThemeContent() method injects view content into a layout within the current theme. It supports nested view component loading and variable passing.
  </p>

  <h2>Basic Usage</h2>
  <p>Here is the basic usage of <code>putThemeContent</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.</p>
  <CodeSnippet src="4.0/controller/putthemecontent/1" />
  <h3>Parameters</h3>
  <p>
    This method has required 1 parameter that is $view_file_path.
  </p>
  <h4>$view_file_path</h4>
  <p>
    Relative theme location filename without .php extension.
  </p>

  <h4>$forwarded_data</h4>
  <p>
    Associative array of data to pass to the view. This parameter was optional.
  </p>

  <h3>Return Value</h3>
  <ul>
    <li>Returns 0 on successful view injection</li>
    <li>Returns instance of current class ($this) on failure</li>
    <li>Triggers E_USER_ERROR if view file cannot be loaded</li>
  </ul>

  <h3>Behavior</h3>
  <ul>
    <li>Constructs full view path using theme directory</li>
    <li>Checks if view file exists</li>
    <li>Creates temporary session storage for passed variables</li>
    <li>Extracts variables into current scope</li>
    <li>Buffers view content using output buffering</li>
    <li>Appends buffered content to theme content</li>
    <li>Cleans up temporary session data</li>
  </ul>

  <h3>Error Handling</h3>
  <p>The method will trigger a user error if:</p>
  <ul>
    <li>The specified view file does not exist</li>
    <li>The full path cannot be constructed</li>
  </ul>

  <h2>Examples</h2>
  <p>
    Here is the example implementation of putThemeContent method.
  </p>

  <h3>Example 1: Basic Usage, Directory Structure, and html view example code</h3>
  <CodeSnippet src="4.0/controller/putthemecontent/2" />

  <p>Directory structure</p>
  <CodeSnippet src="4.0/controller/putthemecontent/3" />

  <p>Example of app/view/front/home/home.php file content</p>

  <CodeSnippet src="4.0/controller/putthemecontent/4" />

  <h2>Notes</h2>
  <ul>
    <li>View files must have .php extension</li>
    <li>View paths are relative to the theme directory</li>
    <li>Variables passed in $forwarded_data array become available in view scope</li>
    <li>Content is buffered and not immediately output</li>
    <li>Must call render method to display collected content</li>
  </ul>

  <div class="message is-info">
    <div class="message-body">
      <p>
        <b>Info</b>
      </p>
      <p>
        The <NuxtLink to="/4.0/id/controller/putthemecontent/">putThemeContent <i class="fa fa-window-restore"></i></NuxtLink>, <DocLink to="/4.0/controller/putjscontent/">putJsContent <i class="fa fa-window-restore"></i></DocLink> and <NuxtLink to="/4.0/id/controller/loadlayout/">loadLayout <i class="fa fa-window- restore"></i></NuxtLink> methods has the ability to buffer view components.
        So the view component(s) that collected from the methods are not directly show up on browser, but only displayed while called <NuxtLink to="/4.0/id/controller/render/">render <i class=" fa method fa-window-restore"></i></NuxtLink> method.
      </p>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/putjsready/" class="btn">
        <i class="fa fa-chevron-left"></i>
        putJsReady
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/render/" class="btn">
        render
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'putThemeContent Method',
  description: 'Learn more about putThemeContent method from SENE_Controller class on Seme Framework 4'
}
</script>
