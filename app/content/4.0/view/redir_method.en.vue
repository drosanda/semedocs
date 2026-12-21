<template>
                <h1 class="">Method <code>redir</code> (Redirect)</h1>
                <p>The <code>redir</code> method is used to redirect the web page to the same page or another page.
                  This method has 3 parameters:</p>
                  <ul>
                      <li><code>target_url</code> *required, contains the full url address.</li>
                      <li><code>waiting_time</code> default: 0, the waiting time in seconds.</li>
                      <li><code>redirect_method</code> default: 0, the type or method used to perform the redirect. If the value is 0 it uses the PHP redirect header, otherwise it uses the meta http redirect.</li>
                  </ul>

                <h2 class="">Example</h2>
                <p>
                  The following is an example of using the redir method
                </p>
                <CodeSnippet src="4.0/view/redir_method/1" />

  <div class="nav-bottom">
            <div class="nav-bottom-left">
              <DocLink to="/4.0/view/cdn_url" class="btn">
                <i class="fa fa-chevron-left"></i>
                cdn_url
              </DocLink>
            </div>
            <div class="nav-bottom-right">
              <DocLink to="/4.0/view/" class="btn">
                View
                <i class="fa fa-chevron-right"></i>
              </DocLink>
            </div>
          </div>
</template>

<script>
export const meta = {
  title: 'Redir Method',
  description: 'Learn more about using the Redir method in Seme Framework 4.'
}
</script>
