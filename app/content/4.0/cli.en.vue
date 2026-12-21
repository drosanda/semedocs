<template>
              <h1 class="">Command Line Interface</h1>
              <p>Seme Framework now supporting command line interface (CLI) for executing the framework through the CLI.</p>

              <h2>Basic Usage</h2>
              <p>Please make sure you are in same directory with root framework directory</p>

              <CodeSnippet src="4.0/cli/1" />

              <h2>Example</h2>
              <p>
                In the example we will introduce how Seme Framework can be integrated with Cron Job
              </p>

              <h3>CronJob</h3>
              <p>If you want integrating with cron job executed every 4am and want to executed method fix in class home inside api_cron directory.</p>
              <CodeSnippet src="4.0/cli/2" />
              <p>You can adjusted the <code>/usr/bin/php</code> depends on your system.</p>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/uri_routing/admin/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Uri Routing: Admin
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/globals/" class="btn">
              Globals
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Command Line Interface (CLI)',
  description: 'Learn more about how to use Command Line Interface (CLI) on Seme Framework 4 through this documentation.'
}
</script>
