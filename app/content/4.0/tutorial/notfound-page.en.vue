<template>
              <h1 class="">Create Not found page</h1>
              <p>
                The "Not Found" page is a designed page to handle fallback when the requested URL does not exist or is not found in app/controller. In this tutorial, we will create a Not Found page using MaterializeCSS design. 
                Therefore, make sure to complete <DocLink to="/4.0/tutorial/introduction/#part2">Tutorial Part 2 on Introduction</DocLink> before proceeding with this tutorial. 
                So that the view settings, view components, as well as themes have been set up and are running smoothly.
              </p>

              <img width="1656" height="594" src="/img/tutorial/notfound/notfound-page-example.png" alt="Notfound page example" />

              <h2>Create HTML Layout</h2>
              <p>
                First, we will create a special layout for the Not Found page.
                 Usually, this Not Found page has a different HTML structure compared to other pages, so it should have a special layout.
                Create a new file in <code>app/view/front/layout/error_404.php</code> for the Not Found layout.
              </p>
              <CodeSnippet src="4.0/tutorial/notfound-page/1" />

              <h2>Adjusment for Notfound controller</h2>
              <p>
                After we created the html layout. Now, we need to create or edit the notfound controller at <code>app/controller/notfound.php</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/notfound-page/2" />


              <h2>Test the notfound page</h2>
              <p>
                To test the notfound page that we have created before. We can test it using randomized url after the base_url. As you can see on this example below:
              </p>
              <CodeSnippet src="4.0/tutorial/notfound-page/3" />

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/introduction/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Introduction
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/navigation/" class="btn">
              Tutorial: Navigation
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Customize Notfound Page',
  description: 'Learn about Customize Notfound Page using Seme Framework 4.',
  name: 'Seme Framework 4 Tutorial'
}
</script>
