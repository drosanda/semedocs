<template>
  <h1 class="">The <code>script.json</code> File</h1>
  <p>
    The script.json file contain about script tags for javascript source file.
    This file are required for creating a theme.
  </p>

  <h2>Location</h2>
  <p>
    The location of this file is inside a theme directory.
  </p>
  <CodeSnippet src="3.2/view/script_json/1" />

  <h2 class="">How It Works</h2>
  <p>
    The script.json file processed by SENE_Controller class constructor and outputed by getJsFooter().
  </p>

  <h5>Example Usage with JSON String</h5>
  <p>
    Here is the example codes for script.json file using <b>json string</b>.
  </p>
  <CodeSnippet src="3.2/view/script_json/2" />

  <h2>The <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> Keyword</h2>
  <p>
    script.json support <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> keyword for replacing value from Seme Framework configuration.
  </p>
</template>

<script>
export const meta = {
  title: 'The script.json File',
  description: 'Learn how to use script.json file on Seme Framework version 3.2.x.'
}
</script>
