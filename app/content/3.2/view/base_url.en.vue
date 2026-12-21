<template>
  <h1 class="">The <code>&#123;&#123;base_url&#125;&#125;</code> Keyword</h1>
  <p>
    Seme Framework support <code>&#123;&#123;base_url&#125;&#125;</code> keyword for replacing the keyword with <code>$site</code> value in <DocLink to="/3.2/configuration/">Seme Framework Configuration</DocLink>.
  </p>

  <h2 class="">The Configuration</h2>
  <p>
    The BASE URL purpose is to get base url value from the configuration. Here is example codes on development.php file.
  </p>
  <CodeSnippet src="3.2/view/base_url/1" />

  <h2 class="">How It Works</h2>
  <p>
    This <code>&#123;&#123;base_url&#125;&#125;</code> keyword only processed on <code>theme.json</code> and <code>script.json</code> files.
  </p>

  <h2 class="">Fallback</h2>
  <p>
    If configuration fails, this will be replaced by empty string.
  </p>
</template>

<script>
export const meta = {
  title: 'The {{base_url}} keyword',
  description: 'Learn how to use The {{base_url}} keyword on Seme Framework 3.2.5.'
}
</script>
