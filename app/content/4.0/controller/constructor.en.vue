<template>
              <h1 class="">Constructor method</h1>
              <p>
                The Constructor method will loaded all parent class that required for a controller.
                This method is very important for Seme Framework Controller.
                Usually the parent constructor are executed after class constructor.
              </p>
              <div class="message is-info">
                <div class="message-body">
                  <p>If the constructor method is missed, you may get unexpected result.</p>
                </div>
              </div>

              <h2>Basic Usage</h2>
              <p>
                Here is the basic usage for <code>__construct</code> method from <NuxtLink to="/4.0/id/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></NuxtLink> class.
              </p>
              <CodeSnippet src="4.0/controller/constructor/1" />
              <h3>Parameters</h3>

              <p>This method does not need any parameter.</p>

              <h2>Example</h2>
              <p>Here is the full example usage for <code>__construct</code> method.</p>
              <CodeSnippet src="4.0/controller/constructor/2" />

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/controller" class="btn">
              <i class="fa fa-chevron-left"></i>
              Config Property
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/controller/getadditional" class="btn">
              Get Additional Method
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: '__construct method',
  description: 'Learn more about from __construct on SENE_Controller class Seme Framework.'
}
</script>
