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
              <CodeSnippet src="4.0/view/script_json/1" />

              <h2 class="">How It Works</h2>
              <p>
                The script.json file processed by <DocLink to="/4.0/controller/constructor/">SENE_Controller class constructor</DocLink> and outputed by <DocLink to="/4.0/controller/getjsfooter/">getJsFooter()</DocLink>.
              </p>

              <h5>Example Usage with JSON String</h5>
              <p>
                Here is the example codes for script.json file using <b>json string</b>.
              </p>
              <CodeSnippet src="4.0/view/script_json/2" />

              <h5>Example Usage with JSON Object</h5>
              <p>
                Here is the example codes for script.json file using <b>json object</b>.
              </p>
              <p>
                This method only supported from Seme Framework 4.0.2 above.
              </p>
              <CodeSnippet src="4.0/view/script_json/3" />

              <h2>The <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> Keyword</h2>
              <p>
                script.json support <code>&#123;&#123;cdn_url&#125;&#125;</code> and <code>&#123;&#123;base_url&#125;&#125;</code> keyword for replacing value from Seme Framework configuration.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/cdn_url/" class="btn">
              <i class="fa fa-chevron-left"></i>
              cdn_url
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/theme_json/" class="btn">
              theme.json
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'The script.json File',
  description: 'Learn how to use script.json file on Seme Framework 4 theme.'
}
</script>
