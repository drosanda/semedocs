<template>
  <h1 class="">Seme Log Library</h1>
  <p>The <code>seme_log</code> library is for logging some text or result into file log. Seme log will create and put new file seme.log in root project or in app/cache/seme.log depending directory access on your script.</p>
  <hr>
  <h2>How to use</h2>
  <p>First we have to loaded library by using library loaded:</p>
  <CodeSnippet src="3.2/library/seme_log/1" />
  <p>You can put library loader in constructor of controller or on each method in your controller.</p>
  <h2>Basic Usage</h2>
  <p>Seme Log only have one method called <b>write</b> for writting log into file log. Here is the example:</p>
  <CodeSnippet src="3.2/library/seme_log/2" />
  <p>And then this is the result if we open file seme.log</p>
  <CodeSnippet src="3.2/library/seme_log/3" />
  <h3>Advanced Result</h3>
  <p>If you used *nix Operating System, you can <code>tail -f seme.log</code> for realtime view log.</p>
</template>

<script>
export const meta = {
  title: 'Seme_Log',
  description: 'Learn more about Seme_Log Library on Seme Framework version 3.2.5'
}
</script>
