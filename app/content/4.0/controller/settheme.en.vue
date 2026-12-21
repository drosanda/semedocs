<template>
  <h1 class="">setTheme Method</h1>
  <p>
    The <code>setTheme</code> method purpose is for set a theme view for current controller.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage of <code>setTheme</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <CodeSnippet src="4.0/controller/settheme/1" />

  <h3>Parameters</h3>
  <p>
    setTheme requires 1 parameter it is $theme_name.
  </p>

  <h4>$theme_name</h4>
  <p>
    The <code>$theme_name</code> value can be a directory name under <code>app/view</code>, learn more about <DocLink to="/4.0/view">view theme <i class="fa fa-window-restore"></i></DocLink>.
  </p>
  <h5>Theme Name Requirements</h5>
  <p>The valid themes should contain these files with this directory structure.</p>
  <CodeSnippet src="4.0/controller/settheme/2" />

  <h2>Example</h2>
  <p>Here is the example for <code>setTheme</code> method.</p>
  <CodeSnippet src="4.0/controller/settheme/3" />
  <p>So, the directory <code>homepage</code> should be existed on the directory structure.</p>
  <CodeSnippet src="4.0/controller/settheme/4" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/setshortcuticon/" class="btn">
        <i class="fa fa-chevron-left"></i>
        setShortcutIcon
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/settitle/" class="btn">
        setTitle
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'setTheme Method',
  description: 'Learn more about setTheme Method from SENE_Controller on Seme Framework version 4'
}
</script>
