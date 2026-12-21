<template>
              <h1 class="">Staging</h1>
              <p>
                On staging file, you can put your configuration for staging environment.
                Like database connection, base url, etc. Also, you can put any additional config values of staging phase only.
              </p>
              <p>
                You have to exclude the <code>app/config/staging.php</code> from git by adding it on <code>.gitignore</code>.
                So, you can pull at any time in staging server.
                But, be careful wrong configuration can deleted some files or directories.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/development/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Development phase
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/production/" class="btn">
              Production phase
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Configuration for  Staging',
  description: 'Learn more about how to configuring Seme Framework 4 in staging phase'
}
</script>
