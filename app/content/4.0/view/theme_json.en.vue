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
              <CodeSnippet src="4.0/view/theme_json/1" />

              <h2 class="">How It Works</h2>
              <p>
                The theme.json file processed by <DocLink to="/4.0/controller/constructor/">SENE_Controller class constructor</DocLink> and outputed by <DocLink to="/4.0/controller/getadditional/">getAdditional()</DocLink>.
              </p>

              <h5>Example Usage with JSON String</h5>
              <p>
                Here is the example codes for theme.json file using <b>json string</b>.
              </p>
              <CodeSnippet src="4.0/view/theme_json/2" />

              <h5>Example Usage with JSON Object</h5>
              <p>
                Here is the example codes for theme.json file using <b>json object</b>.
              </p>
              <p>
                This method only supported from Seme Framework 4.0.2 above.
              </p>
              <CodeSnippet src="4.0/view/theme_json/3" />

              <h2>The <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> Keyword</h2>
              <p>
                theme.json support <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> keyword for replacing value from Seme Framework configuration.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/script_json/" class="btn">
              <i class="fa fa-chevron-left"></i>
              script.json
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/theme/" class="btn">
              Theme
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'The theme json File',
  description: 'Learn how to use theme.json file on Seme Framework 4 theme.'
}
</script>
