<template>
              <h1 class="">Configuration Environment</h1>
              <p>
                Seme Framework has supported configuration file by environments.
              </p>

              <h2 class="">Prioritize</h2>
              <p>
                Seme Framework will read the configuration with this order:
              </p>
              <ol>
                <li><code>production.php</code></li>
                <li><code>staging.php</code></li>
                <li><code>development.php</code></li>
              </ol>

              <h2 class="">Production Phase</h2>
              <p>
                On <code>production.php</code> file, you can put your configuration for <code>production environment</code>.
                Like database connection, base url, etc. Also, you can put any additional config values of <code>production phase</code> only.
              </p>
              <p>
                You have to exclude the <code>app/config/production.php</code> from git by adding it on <code>.gitignore</code>.
                So, you can pull at any time in production server.
                But, be careful wrong <code>.gitignore</code> configuration can deleted some files or directories.
              </p>

              <h2 class="">Staging Phase</h2>
              <p>
                On <code>staging.php</code> file, you can put your configuration for <code>staging environment</code>.
                Like database connection, base url, etc. Also, you can put any additional config values of <code>staging phase</code>  only.
              </p>
              <p>
                You have to exclude the <code>app/config/staging.php</code> from git by adding it on <code>.gitignore</code>.
                So, you can pull at any time in staging server.
                But, be careful wrong <code>git</code> configuration can deleted some files or directories.
              </p>

              <h2 class="">Development Phase</h2>
              <p>
                This is default configuration phase. On development file, you can put your configuration for development environment.
                Like database connection, base url, etc. Also, you can put any additional config values of development phase only.
              </p>

              <h3>Example, Base URL with custom port on Development Phase</h3>
              <p>Seme Framework can be running with overriden default http port e.g. <code>8080</code></p>
              <p>Todo so, you have to edit the <code>$site</code> value on <code>app/config/development.php</code> file.</p>

              <CodeSnippet src="4.0/configuration/environment/1" />

              <p>But if using <code>$_SERVER[&#x27;HTTP_HOST&#x27;]</code> there is no necessary to add suffix port after it.</p>
              <CodeSnippet src="4.0/configuration/environment/2" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/routes/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Routes Configuration
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/development/" class="btn">
              Development Environment Configuration
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Configuration Environments',
  description: 'Learn more about how to configuring Seme Framework 4 splitted by environment type'
}
</script>
