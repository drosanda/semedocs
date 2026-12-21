<template>
  <h1 class="">Library</h1>
  <p>Library is a file of collection of file that you can use inside Seme Framework. You can found our library on <code>kero/lib/</code>. Seme Framework has 3 method for loading library.</p>
  <ol>
    <li>instantiate library object automatically,</li>
    <li>instantiate object of library by using different name</li>
    <li>include only library file, so you can instantiate by using its class name.</li>
  </ol>
  <hr>
  <h2>Loading A Library</h2>
  <p>You can load library from controller by using method lib. Method lib has 3 parameter required:</p>
  <ul>
    <li>Location of library file relative to kero/lib/.</li>
    <li>Object name, default name is class name with in lower case format.</li>
    <li>The include method. you can use inc value if you just require_once only your lib. Otherwise library will instantiate automatically.</li>
  </ul>
  <p>Example loading json library in home controller:</p>
  <CodeSnippet src="3.2/library/index/1" />
  <p>After that you can open your base_url on browser and see what you get.</p>
  <h2>List of Library</h2>
  <p>Here is the list of library currently exist on seme framework:</p>
  <ul>
    <li><DocLink to="/3.2/library/seme_log">Seme Log - Logger</DocLink></li>
    <li><DocLink to="/3.2/library/seme_email">Seme Email - Email Sender</DocLink></li>
  </ul>
</template>

<script>
export const meta = {
  title: 'Library',
  description: 'Learn more about Library on Seme Framework version 3.2.5'
}
</script>
