<template>
  <h1 class="">CDN URL Method</h1>
  <p>
    The <code>cdn_url</code> method purpose is to load assets file with CDN URL prefix.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage for <code>cdn_url</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/cdn_url/1" />

  <h3>Parameters</h3>
  <p>cdn_url has 1 parameter there is $location.</p>

  <h4>$location</h4>
  <p>
    Value for $location can be an relative url without CDN URL prefix.
  </p>

  <h2 class="">The Configuration</h2>
  <p>
    The CDN URL purpose is to create base url for CDN usage. Here is example codes on development.php file.
  </p>
  <CodeSnippet src="4.0/controller/cdn_url/2" />

  <h2>Example Usage</h2>
  <p>Here is the example usage cdn_url in a view file.</p>

  <CodeSnippet src="4.0/controller/cdn_url/3" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller" class="btn">
        <i class="fa fa-chevron-left"></i>
        Controller
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/config/" class="btn">
        Config property
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'CDN URL Method',
  description: 'Learn more about cdn_url method from SENE_Controller class on Seme Framework version 4.'
}
</script>
