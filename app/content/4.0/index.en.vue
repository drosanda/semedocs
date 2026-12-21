<template>
              <h1 class="is-size-1">Seme Framework <span>4</span></h1>
              <div class="badges">
                <img width="90" height="20" src='https://img.shields.io/badge/version-4.0.3-ed6f75' alt="version" />
                <img width="90" height="20" src='https://img.shields.io/badge/lang-en-e9bd2e' alt="version" />
                <img width="90" height="20" src="https://codecov.io/gh/drosanda/seme-framework/branch/master/graph/badge.svg?token=3WRW0SNO41" alt="code coverage" />
              </div>
              <p>
                In version 4.0.3 Seme Framework has main target is using JSON object for template configuration.
                The first thing on this version is modified the configuration files to single files only.
                And then we have to optimizing the codes and the memory used by using XDebug and qcachegrind for viewing memory used.
              </p>
              <h2>Key Features</h2>
              <p>This framework still using Mode View Controller life cycle:</p>
              <hr>
              <div class="columns">
                <div class="column"><i>Deployable</i>. Single file configuration for development, staging and production. So you can deploy apps into server git support.</div>
                <div class="column"><i>Libraries</i>. Do not worry with libraries, as long as you can use Composer. You can put any composer project into kero/lib directory.</div>
                <div class="column"><i>Admin Friendly</i>. Seme Framework has specaial re-routing feature for admin page, without refactoring the MVC. And re-routing for any purpose.</div>
                <div class="column"><i>Optimized</i>. With combination of XDebug and qcachegrind Seme Framework has optimized little by little.</div>
              </div>
              <hr>
              <h2>Whats New</h2>
              <ol class="1">
                <li>Merged Configuration files into single files. Split configuration by development, staging, and production for fast deploying.</li>
                <li>Add bin directory into kero.</li>
                <li>Split function into functions.php files.</li>
                <li>Optimized MySQLi library.</li>
                <li>Optimized Controller library.</li>
                <li>Replacing str_replace to strtr if possible.</li>
              </ol>
              <hr>
              <h2>License</h2>
              <p>Seme Framework licensed under MIT.</p>
              <h2>Question and Answer</h2>
              <p>Feel free to ask me on my <a href="https://instagram.com/drosanda/" target="_blank">instagram</a>, <a href="https://facebook.com/drs11/" target="_blank">facebook</a>, or open an issue on <a href="https://github.com/drosanda/seme-framework/issues" target="_blank">github</a>.</p>

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <NuxtLink to="/version/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Versions
            </NuxtLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/requirements/" class="btn">
              Requirements
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  suffix: '',
  title: 'Seme Framework 4 Documentation',
  description: 'Learn more about Seme Framework 4 through this documentation.'
}
</script>
