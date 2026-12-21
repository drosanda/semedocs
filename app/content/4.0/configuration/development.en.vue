<template>
              <h1 class="">Development</h1>
              <p>
                The development phase is the stage where the application is built on each computer. Usually the settings for this development phase vary greatly. Some are standard and some are not, depending on the development of the application.
              </p>
              <p>
                Using the Seme Framework allows for 3 types of development environments, namely the development phase, the staging phase, and the production phase. In the development phase, the settings are stored in app/config/development.php.
              </p>
              <p>
                Separate environment settings for the development phase allow things like database connections, base urls, and other additional settings to be different from the staging and production environments.
              </p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/environment/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Development Environment Configuration
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/staging/" class="btn">
              Staging Phase
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Configuration for Development',
  description: 'Learn more about how to configuring Seme Framework 4 in development phase'
}
</script>
