<template>
  <h1 class="">WideImage Library</h1>
  <p>
    Seme Framework running well with WideImage, read more about <a href="http://wideimage.sourceforge.net/" target="_blank">WideImage <i class="fa fa-external-link"></i></a>.
  </p>

  <h2>Installation</h2>
  <p>
    Download the WideImage library, and then put <code>wideimage</code> directory under <code>app/kero/lib</code>.
  </p>
  <CodeSnippet src="4.0/library/wideimage/1" />

  <h2>Load the WideImage</h2>
  <p>
    For loading WideImage into a controller class, simply using <DocLink to="/4.0/controller/lib/">lib <i class="fa fa-window-restore"></i></DocLink> method in a controller.
  </p>
  <CodeSnippet src="4.0/library/wideimage/2" />

  <h2>Example Usage</h2>
  <p>
    This is full example for upload image and then create thumbnail using <code>WideImage</code> for image resizer.
  </p>
  <CodeSnippet src="4.0/library/wideimage/3" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/library/seme_log/" class="btn">
      <i class="fa fa-chevron-left"></i>
        Seme_Log
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/cli/" class="btn">
        CLI
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'WideImage Library',
  description: 'Learn more about WideImage library with Seme Framework 4'
}
</script>
