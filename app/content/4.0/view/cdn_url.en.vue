<template>
              <h1 class="">The <code>&#123;&#123;cdn_url&#125;&#125;</code> Variable</h1>
              <p>
                Seme Framework support <code>&#123;&#123;cdn_url&#125;&#125;</code> keyword for replacing the keyword with <code>$cdn_url</code> value in <DocLink to="/4.0/configuration/">Seme Framework Configuration</DocLink>.
              </p>

              <h2 class="">The Configuration</h2>
              <p>
                The CDN URL purpose is to create base url for CDN usage. Here is example codes on development.php file.
              </p>
              <CodeSnippet src="4.0/view/cdn_url/1" />

              <h2 class="">How It Works</h2>
              <p>
                This <code>&#123;&#123;cdn_url&#125;&#125;</code> keyword only processed on <code>theme.json</code> and <code>script.json</code> files.
              </p>

              <h2 class="">Fallback</h2>
              <p>
                If the value from configuration is empty, the <code>$base_url</code> value from Seme Framework configuration will be used as default value.
              </p>

              <CodeSnippet src="4.0/view/cdn_url/2" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/base_url/" class="btn">
              <i class="fa fa-chevron-left"></i>
              base_url
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/" class="btn">
              View
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'The {{cdn_url}} Variable',
  description: 'Learn how to use the {{cdn_url}} variable for script.json and theme.json in Seme Framework 4.'
}
</script>
