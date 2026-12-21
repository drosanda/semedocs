<template>
              <h1 class="">Create Web Page Navigation</h1>
              <p>
                Navigation is used in websites to navigate from one page to another.
                This navigation is usually located at the top of the webpage.
                In this tutorial, we will create a <code>view component</code> navigation bar using Bootstrap 3 CSS.
                So, make sure you have completed the second part of the Introduction tutorial at <DocLink to="/4.0/tutorial/introduction/#part2">Introduction Part 2</DocLink> before continuing with this tutorial.
                Thus, the view settings, view components, and theme should already be set up and running well.
              </p>

              <img width="2356" height="624" src="/img/tutorial/navigation/navigation-bar.png" alt="Navigation bar example" />

              <h2>Create Navigation Bar</h2>
              <p>
                Now, we will create a new file on <code>app/view/front/layout/partials/navbar.php</code> with contains navbar bootstrap 3 CSS.
              </p>
              <CodeSnippet src="4.0/tutorial/navigation/1" />

              <h2>Load navbar into <code>one_column</code> layout</h2>
              <p>
                Now, we need to load the navbar into a <code>one_column.php</code> layout using this code below.
              </p>
              <CodeSnippet src="4.0/tutorial/navigation/2" />

              <h2>Test integration of navbar</h2>
              <p>
                Now, its time to test the navbar was loaded properly or not by opening this url on your web browser
              </p>
              <CodeSnippet src="4.0/tutorial/navigation/3" />


              <h2>Reference</h2>
              <p>
                Here is the references:
              </p>
              <ol>
                <li>
                  <a href="https://www.w3schools.com/bootstrap/bootstrap_navbar.asp" target="_blank">Navbar Bootstrap 3 <i class="fa fa-external-link"></i></a>
                </li>
                <li>
                  <DocLink to="/4.0/controller/getthemeelement/" target="_blank">getThemeElement <i class="fa fa-window-restore"></i></DocLink>
                </li>
                <li>
                  <DocLink to="/4.0/controller/loadlayout/" target="_blank">loadLayout <i class="fa fa-window-restore"></i></DocLink>
                </li>
                <li>
                  <DocLink to="/4.0/view/theme/" target="_blank">View Theme <i class="fa fa-window-restore"></i></DocLink>
                </li>
              </ol>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial" class="btn">
              <i class="fa fa-chevron-left"></i>
              Tutorial: Notfound Page
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/login-register" class="btn">
              Tutorial: Login Register
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Create Navigation',
  description: 'Learn how to create navigation on Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
