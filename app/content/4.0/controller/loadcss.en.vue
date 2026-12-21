<template>
  <h1 class="">loadCss Method</h1>
  <p>
    The <code>loadCss</code> method purpose is for loading css file from a controller.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>loadCss</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/loadcss/1" />

  <h3>Parameters</h3>
  <p>loadCSS has 1 required parameter and 1 optional parameter.</p>

  <h4>$src</h4>
  <p>
    The <code>$src</code> value can be an relative url by using <DocLink to="/4.0/globals/#base_url">base_url() <i class="fa fa-window-restore"></i></DocLink> function or using CDN url by using <DocLink to="/4.0/controller/cdn_url/">cdn_url() <i class="fa fa-window-restore"></i></DocLink> method or a plain external URL.
  </p>

  <h4>$utype</h4>
  <p>The <code>$utype</code> value indicates the load position of css after load.
    Here is the list of compatible values:</p>
    <ul>
      <li><code>before</code>, its mean css will be loaded before <DocLink to="/4.0/view/theme_json/">theme.json <i class="fa fa-window-restore"></i></DocLink> list.</li>
      <li><code>after</code>, its mean css will be loaded after <DocLink to="/4.0/view/theme_json/">theme.json <i class="fa fa-window-restore"></i></DocLink> list.</li>
    </ul>

  <h2>Example Usage</h2>
  <p>
    Here is the full example for <code>loadCss</code> method by using used external css resource.
  </p>
  <CodeSnippet src="4.0/controller/loadcss/2" />

  <h3>Relative CSS File</h3>
  <p>
    If want to used relatives css resource, simply use.
  </p>
  <CodeSnippet src="4.0/controller/loadcss/3" />

  <h3>Full Example</h3>
  <p>
    Here is the full example on blog.php file controller.
  </p>

  <CodeSnippet src="4.0/controller/loadcss/4" />

  <div class="message is-warning">
    <div class="message-body">
      <p><b>Caution</b></p>
      <p>Please make sure this method has been loaded from <DocLink to="/4.0/tutorial/introduction/#view_html_head">header html  <i class="fa fa-window-restore"></i></DocLink> template, with the following order:</p>
      <ul>
        <li><DocLink to="/4.0/controller/getadditionalbefore/">&#x3C;?php $this-&#x3E;getAdditionalBefore()?&#x3E; <i class="fa fa-window-restore"></i></DocLink></li>
        <li><DocLink to="/4.0/controller/getadditional/">&#x9;&#x3C;?php $this-&#x3E;getAdditional()?&#x3E; <i class="fa fa-window-restore"></i></DocLink></li>
        <li><DocLink to="/4.0/controller/getadditionalafter/">&#x9;&#x3C;?php $this-&#x3E;getAdditionalAfter()?&#x3E; <i class="fa fa-window-restore"></i></DocLink></li>
      </ul>
    </div>
  </div>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/load/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Load method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/loadlayout/" class="btn">
        loadLayout method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'loadCss Method',
  description: 'Learn more about loadCss method from SENE_Controller class on Seme Framework 4.'
}
</script>
