<template>
  <h1 class="">WideImage Library</h1>
  <p>
    Seme Framework running well with WideImage, read more about <a href="http://wideimage.sourceforge.net/" target="_blank">WideImage <i class="fa fa-external-link"></i></a>.
  </p>

  <h2>Installation</h2>
  <p>
    Download the WideImage library, and then put <code>wideimage</code> directory under <code>app/kero/lib</code>.
  </p>
  <CodeSnippet src="3.2/library/wideimage/1" />

  <h2>Load the WideImage</h2>
  <p>
    For loading WideImage into a controller class, simply using lib method in a controller.
  </p>
  <CodeSnippet src="3.2/library/wideimage/2" />

  <h2>Example Usage</h2>
  <p>
    This is full example for upload image and then create thumbnail using <code>WideImage</code> for image resizer.
  </p>
  <CodeSnippet src="3.2/library/wideimage/3" />
</template>

<script>
export const meta = {
  title: 'WideImage Library',
  description: 'Learn more about WideImage library with Seme Framework 3.2.5'
}
</script>
