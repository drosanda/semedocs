<template>
              <h1 class="">Send Email</h1>
              <p>
                Sending email is a common step in web-based applications, used to build features such as forgot password, email verification, and notifications.
                Seme Framework already has a library for sending email. However, make sure <code>send_mail</code> is also installed on the server.
                The Seme Email library does not support custom SMTP or other libraries either.
                So whatever needs to be configured lives in the send_mail application, not at the code level.
              </p>

              <div class="message is-info">
                <div class="message-body">
                  <p>An application for sending email is usually installed on the server.</p>
                   <ul>

                   </ul>
                </div>
              </div>

              <img width="1656" height="594" src="/img/tutorial/notfound/notfound-page-example.png" alt="Notfound page example" />

              <h2>Creating the layout</h2>
              <p>
                First, we will create a dedicated layout for <code>notfound</code>.
                A notfound page usually has a different HTML structure from other pages, so it needs its own layout.
                Create a new file at <code>app/view/front/page/notfound.php</code> for the notfound layout.
              </p>
              <CodeSnippet src="4.0/tutorial/send-email/1" />

              <h2>Adjusting the Notfound Controller</h2>
              <p>
                Once the layout is done, all that is left is to adjust <code>app/controller/notfound.php</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/send-email/2" />


              <h2>Trying out the notfound page</h2>
              <p>
                To try the notfound page, simply type any URL after the base_url. See the example below
              </p>
              <CodeSnippet src="4.0/tutorial/send-email/3" />

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/notfound-page/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Not Found
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/static-page/" class="btn">
              Tutorial: Static Page
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Send Email',
  description: 'Learn the tutorial on sending email in Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
