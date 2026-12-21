<template>
              <h1 class="">The <code>&#123;&#123;base_url&#125;&#125;</code> Variable</h1>
              <p>
                Seme Framework support <code>&#123;&#123;base_url&#125;&#125;</code> keyword for replacing the keyword with <code>$site</code> value in <DocLink to="/4.0/configuration/">Seme Framework Configuration</DocLink>.
              </p>

              <h2 class="">The Configuration</h2>
              <p>
                The BASE URL purpose is to get base url value from the configuration. Here is example codes on development.php file.
              </p>
              <CodeSnippet src="4.0/view/base_url/1" />

              <h2 class="">How It Works</h2>
              <p>
                This <code>&#123;&#123;base_url&#125;&#125;</code> keyword only processed on <code>theme.json</code> and <code>script.json</code> files.
              </p>

              <h2 class="">Fallback</h2>
              <p>
                If configuration fails, this will be replaced by empty string.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/view/variable" class="btn">
              <i class="fa fa-chevron-left"></i>
              View
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/view/cdn_url" class="btn">
              cdn_url
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'The {{base_url}} Variable',
  description: 'Learn how to use the {{base_url}} variable for script.json and theme.json in Seme Framework 4.'
}
</script>
