<template>
  <h1 class="">The <code>theme.json</code> File</h1>
  <p>
    The theme.json file contain about css links tags to use in inside head tag.
    This file are required for creating a theme.
  </p>

  <h2>Location</h2>
  <p>
    The location of this file is inside a theme directory.
  </p>
  <CodeSnippet src="3.2/view/theme_json/1" />

  <h2 class="">How It Works</h2>
  <p>
    The theme.json file processed by SENE_Controller class constructor and outputed by <DocLink to="/3.2/controller/getadditional/">getAdditional()</DocLink>.
  </p>

  <h5>Example Usage with JSON String</h5>
  <p>
    Here is the example codes for theme.json file using <b>json string</b>.
  </p>
  <CodeSnippet src="3.2/view/theme_json/2" />

  <h2>The <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> Keyword</h2>
  <p>
    theme.json support <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> keyword for replacing value from Seme Framework configuration.
  </p>
</template>

<script>
export const meta = {
  title: 'The theme.json File',
  description: 'Learn how to use theme.json file on Seme Framework version 3.2.x.'
}
</script>
