<template>
  <h1 class="">getAuthor method</h1>
  <p>
    The <code>getAuthor</code> is for retrieving text that set from <DocLink to="/4.0/controller/setauthor/">setAuthor <i class="fa fa-window-restore"></i></DocLink> method.
  </p>

  <h2>Basic Usage</h2>
  <p>
    Here is the basic usage for <code>getAuthor</code> method from <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
  </p>
  <CodeSnippet src="4.0/controller/getauthor/1" />

  <h3>Parameters</h3>
  <p>
    This method does not require any parameter.
  </p>

  <h2>Example Usage</h2>
  <p>
    Usually this method called inside a layout file. Here is the basic example for <code>getAuthor</code> method that implemented on <code>col-1.php</code> layout file.
  </p>
  <CodeSnippet src="4.0/controller/getauthor/2" />

  <p>
    And then, here is the full file and directory structures.
  </p>
  <CodeSnippet src="4.0/controller/getauthor/3" />

  <p>
    Here is the content of <code>home.php</code> controller file.
  </p>
  <CodeSnippet src="4.0/controller/getauthor/4" />

  <p>
    The meta author page name will be <code>Daeng R</code>.
  </p>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/controller/getadditionalbefore/" class="btn">
        <i class="fa fa-chevron-left"></i>
        getAdditionalBefore
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/controller/getcanonical/" class="btn">
        getCanonical
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'getAuthor method',
  description: 'Learn more about getAuthor method on SENE_Controller class Seme Framework.'
}
</script>
