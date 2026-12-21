<template>
  <h1 class="">Last ID Method</h1>
  <p>
    The <code>last_id</code> method is part of Query Builder that returned postive integer value if an ID has generated automatically from <code>MySQL Auto Increment</code> feature.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage <code>last_id</code> method from <code>$db</code> property on <DocLink to="/4.0/model/#SENE_Model" target="_blank">SENE_Model <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/model/last_id/1" />
  <h3>Parameters</h3>
  <p>This method does not need any parameter.</p>

  <h2>Example</h2>
  <p>
    On this example will show the process of 2 table, that first table will produce the <code>last_id</code>, and then the second table will requires the <code>last_id</code> result.
    Also, with the implementation in a controller class.
  </p>

  <h3>The 1st Model Class</h3>
  <p>
    In the first example for implementation <code>last_id</code> method in a model.
  </p>
  <CodeSnippet src="4.0/model/last_id/2" />
  <h3>The 2nd Model Class</h3>
  <p>
    In the second example create the insert method that requires from <code>last_id</code> result.
  </p>
  <CodeSnippet src="4.0/model/last_id/3" />

  <h3>Controller Class</h3>
  <p>
    In this controller class will show how to use <code>last_id</code> method, from a model and then inserted new data into another model.
  </p>
  <CodeSnippet src="4.0/model/last_id/4" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/model/join/" class="btn">
        <i class="fa fa-chevron-left"></i>
        join Method
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/model/limit/" class="btn">
        limit Method
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Last ID Method',
  description: 'Learn more about last_id method from $db property on SENE_Model class for Seme Framework 4.'
}
</script>
