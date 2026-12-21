<template>
  <h1>Hello From Model</h1>
  <p>On this tutorial we will learn, how to interacted with model from controller.</p>
  <p>First, open files located at <code>app/model/hello_model.php</code>.</p>
  <p>If the file does not exist, create one.</p>
  <p>And then, put this code on it.</p>

  <CodeSnippet src="4.0/tutorial/hello-from-model/1" />
  <p>And then, open and edit the <code>app/controller/home.php</code> again.</p>
  <p>Put model loader on constructor.</p>
  <CodeSnippet src="4.0/tutorial/hello-from-model/2" />
  <p>And then open <code>http://localhost/seme_framework</code>, it should show Hello World from model.</p>
  <img width="654" height="290" alt="hasil akhir tutorial" src="/img/hello-world-from-model.png" />


  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/tutorial/" class="btn">
        <i class="fa fa-chevron-left"></i>
        Tutorials
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/tutorial/get-data/" class="btn">
        Tutorial: Get Data
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Tutorial: Hello from Model',
  description: 'Pelajari selengkapnya tentang basic usage of Seme Framework model version 4.0.0 through this documentation.'
}
</script>
