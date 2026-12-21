<template>
  <h1 class="">Configuration: session.php</h1>
  <p>
    Session configuration define the <code>$_SESSION[$key]</code> used by framework.
    If you installed 2 framework on same server with same login method and same session key, the app will be share same session.
    If you want to separated it, simply fill the session key value uniquely.
    The session configuration located at <code>app/config/session.php</code>.
  </p>
  <h2>Example</h2>
  <CodeSnippet src="3.2/configuration/session/1" />
</template>

<script>
export const meta = {
  title: 'Configuration: session.php',
  description: 'File session.php for Seme Framework version 3.2.x session setting'
}
</script>
