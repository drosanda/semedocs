<template>
  <h1 class="">The <code>&#123;&#123;cdn_url&#125;&#125;</code> Keyword</h1>
  <p>
    Seme Framework support <code>&#123;&#123;cdn_url&#125;&#125;</code> keyword for replacing the keyword with <code>$cdn_url</code> value in <DocLink to="/3.2/configuration/">Seme Framework Configuration</DocLink>.
  </p>

  <h2 class="">The Configuration</h2>
  <p>
    The CDN URL purpose is to create base url for CDN usage. Here is example codes on development.php file.
  </p>
  <CodeSnippet src="3.2/view/cdn_url/1" />

  <h2 class="">How It Works</h2>
  <p>
    This <code>&#123;&#123;cdn_url&#125;&#125;</code> keyword only processed on <code>theme.json</code> and <code>script.json</code> files.
  </p>

  <h2 class="">Fallback</h2>
  <p>
    If the value from configuration is empty, the <code>$base_url</code> value from Seme Framework configuration will be used as default value.
  </p>

  <CodeSnippet src="3.2/view/cdn_url/2" />
</template>

<script>
export const meta = {
  title: 'The {{cdn_url}} keyword',
  description: 'Learn how to use The {{cdn_url}} keyword on Seme Framework 3.2.5.'
}
</script>
