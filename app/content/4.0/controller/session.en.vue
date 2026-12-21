<template>
  <h1 class="">Using Session</h1>
  <p>
    Seme Framework comes with built-in session manager which stored to <code>$_SESSION</code> array with randomize string that define through <DocLink to="/4.0/configuration/session/">configuration</DocLink>.
  </p>

  <h2>Method <code>setKey()</code></h2>
  <p>
    Method <code>setKey()</code> from Sene_controller allowed you to pass array of object or objects to save in session.
  </p>

  <h2>Method <code>getKey()</code></h2>
  <p>
    Method <code>getKey()</code> allowed to get any stored value to session.
  </p>

  <h2>Example</h2>
  <p>
    Here is the example usage for <code>getKey()</code> method and <code>setKey()</code> method.
  </p>
  <CodeSnippet src="4.0/controller/session/1" />

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/resetthemecontent/" class="btn">
        <i class="fa fa-chevron-left"></i>
        resetThemeContent
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/setauthor/" class="btn">
        setAuthor
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Using Session',
  description: 'Learn more about Using Session from SENE_Controller on Seme Framework 4'
}
</script>
