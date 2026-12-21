<template>
              <h1 class="">Basics of Creating Static Pages</h1>
              <p>
                After learning about <DocLink to="/4.0/tutorial/basic-routing/" target="_blank">routing <i class="fa fa-window-restore"></i></DocLink>, we will learn how to create static pages and move between them.
                Before starting this tutorial, make sure you have <DocLink to="/4.0/downloads/" target="_blank">installed and run <i class="fa fa-window-restore"></i></DocLink> Seme Framework.
                It is assumed that Seme Framework runs on <code>XAMPP</code> and is installed in <code>D:/XAMPP/htdocs/seme_framework</code>.
                Then open Atom IDE, VsCode or notepad++. After that choose <code>file / Open Directory</code> and point it to the Seme Framework installation folder or directory.
              </p>

              <h2>Setting up base_url()</h2>
              <p>
                Before continuing, first check the value of the <code>$site</code> variable in the file <code>app/config/development.php</code>, and make sure its value is <code>http://localhost/seme_framework/</code>.
                See the example configuration for details.
              </p>

              <CodeSnippet src="4.0/tutorial/basic-static/1" />

              <h2>Creating the Product Controller</h2>
              <p>
                Create a new file at <code>app/controller/produk.php</code> to create the product Controller.
                Then, write this code inside the <code>produk.php</code> file and save it.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/2" />
              <p>
                After that open the Browser, go to the address <code>localhost/seme_framework/produk/</code> and press enter to open the page. If the text from the controller appears, you have successfully created a new page.
              </p>

              <h3>Changing the contents of the Home Controller</h3>
              <p>
                Now we will try to add a link with the tag <code>&#x3C;a href=&#x22;...&#x22;&#x3E;...&#x3C;/a&#x3E;</code> so that it points to the Product page.
                To do so, we will edit the file <code>app/controller/home.php</code> and change its contents to match the code example below.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/3" />
              <p>
                After that open the Browser, go to the address <code>localhost/seme_framework/</code> and press enter to open the page. If the text from the home controller appears, you have successfully changed the Home controller.
              </p>

              <h3>Adding a Product <em>List</em></h3>
              <p>
                Now we will add a product list, namely product A and product B for illustration.
                Do not forget to add a link back to the home page, also with the tag <code>&#x3C;a href=&#x22;...&#x22;&#x3E;...&#x3C;/a&#x3E;</code>.
                To do so, open the file <code>app/controller/produk.php</code> and replace its contents with the code example below.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/4" />
              <p>
                After that open the Browser, go to the address <code>localhost/seme_framework/produk/</code> and press enter to open the page. If the text from the home controller appears, you have successfully changed the Home controller.
              </p>

              <h2>Creating an example of a deeper page</h2>
              <p>
                Now we will try to create an example of a deeper page for the products, namely the product detail page.
              </p>

              <h3>Changing the contents of the <code>Home</code> Controller</h3>
              <p>
                Now we will try to add a title with the tag <code>&#x3C;h1&#x3E;...&#x3C;/h1&#x3E;</code> and <code>&#x3C;p&#x3E;...&#x3C;/p&#x3E;</code> for the subtitle.
                To do so, we will edit the file <code>app/controller/home.php</code> and change its contents to match the code example below.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/5" />
              <p>
                After that open the Browser, go to the address <code>localhost/seme_framework/</code> and press enter to open the page. If the text from the home controller appears, you have successfully changed the Home controller.
              </p>

              <h3>Adding Product Details</h3>
              <p>
                Now we will add 2 new methods, namely the methods <code>a()</code> and <code>b()</code> in the <code>Produk</code> class.
                Replace the contents of the file <code>app/controller/produk.php</code> with the source code below.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/6" />
              <p>
                After that open the Browser, go to the address <code>localhost/seme_framework/produk/</code> and press enter to open the page. If the text from the home controller appears, you have successfully changed the Home controller.
              </p>

              <h2>Using the Product Directory</h2>
              <p>
                Now we will try to create an example of a product page using a directory.
              </p>

              <h3>Create the <code>Produk</code> directory</h3>
              <p>
                First, create the <code>produk</code> directory inside <code>app/controller</code>.
              </p>

              <h3>Move the <code>produk</code> controller</h3>
              <p>
                Then, move the controller <code>app/controller/produk.php</code> into the directory as <code>app/controller/produk/produk.php</code>.
              </p>

              <h3>Rename the file and class of the <code>Produk</code> controller</h3>
              <p>
                After that rename the class and controller <code>Produk</code> to <code>Home</code>, and likewise rename the file to <code>app/controller/produk/home.php</code>.
                For more details, see the code example below.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/7" />

              <h3>Shift in the URL Segment Map</h3>
              <p>
                When we use a directory for the products, the URL segments change as well.
                Where they originally pointed to a method inside the product class, after using a directory the product detail links point to a class instead of a method.
                In this example, the classes being pointed to are <code>class A</code> and <code>class B</code> inside the <code>produk</code> directory.
              </p>

              <h3>Creating Class A</h3>
              <p>
                Now we will create class A for the product A detail. Create a new file and save it at <code>app/controlller/produk/a.php</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/8" />

              <h3>Creating Class B</h3>
              <p>
                Now we will create class B for the product B detail. Create a new file and save it at <code>app/controlller/produk/b.php</code>.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-static/9" />

              <p>
                After that open the Browser, go to the address <code>localhost/seme_framework/produk/</code> and press enter to open the page. If the text from the home controller appears, you have successfully changed the Home controller.
              </p>

              <h2>Conclusion</h2>
              <ul>
                <li>
                  From the three examples above, we can conclude that Seme Framework can determine the URL address mapping automatically.
                </li>
                <li>
                  To create a page there are 2 steps.
                  <ol>
                    <li>
                      Create a new file for the view.
                    </li>
                    <li>
                      Then for the Controller class:
                      <ul>
                        <li>
                          create a new controller class, then call its view, or
                        </li>
                        <li>
                          Edit the Controller, add a new <code>function</code> method, then call its view, or
                        </li>
                        <li>
                          Edit the Controller, change an existing method / <code>function</code>, then call its view.
                        </li>
                      </ul>
                    </li>
                  </ol>
                </li>
              </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/basic-routing/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Basic Routing
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/" class="btn">
              Tutorial
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Creating Static Pages',
  description: 'Learn the tutorial on creating static pages in Seme Framework 4, including moving between pages.',
  name: 'Seme Framework 4 Tutorial'
}
</script>
