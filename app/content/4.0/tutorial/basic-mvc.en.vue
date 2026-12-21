<template>
              <h1 class="">MVC Basics</h1>
              <p>
                MVC, or Model View Controller, is a software development method that separates application logic into several parts based on the function of each part.
                Code in Seme Framework is organized as classes, properties, and methods, using the same concepts as Object-Oriented Programming.
              </p>
              <div class="message is-warning">
                <div class="message-body">
                  <p><b>Notice</b></p>
                  <p>Some of this explanation may not follow the rules or theory of Object-Oriented Programming (OOP) strictly.</p>
                  <p>This is only a brief explanation of the usage (<em>Best Practice</em>) of Seme Framework, which uses the concept of Classes and Objects.</p>
                </div>
              </div>
              <p>
                This tutorial has no coding practice.
                It only covers the theory of how to use Seme Framework so you won't be surprised.
                Sometimes programmers are confused when using Seme Framework: some code is invisible, yet it exists and is executed when you write your own code.
                To avoid that, we first have to learn how to structure code with Seme Framework.
              </p>

              <h2>What is a Model?</h2>
              <p>A <b>Model</b> is a specific part of the code that communicates between the code we build and the database. A model usually contains code to fetch data, save data, and delete data from the database.</p>
              <h2>What is a View?</h2>
              <p>A <b>View</b> is a collection of code used specifically to produce the output display. A view usually contains HTML, JavaScript, CSS, and a little PHP used only to print the data.</p>

              <h2>What is a Controller?</h2>
              <p>
                A <b>Controller</b> is code that acts as a bridge between the <b>Model &amp; View</b>. It usually contains PHP code along with its logic. A Controller can also be understood as the identity of an <i>HTTP Request</i> for a web page.
              </p>
              <br>
              <img width="837" height="458" src="https://nyingspot.b-cdn.net/wp-content/uploads/2016/11/konsep-mvc-nyingspot.com_.png" />
              <p>By splitting code according to the MVC concept, application development is expected to be clearer and simpler, and easier to develop and maintain in terms of both code and process flow.</p>

              <h2>Class Structure</h2>
              <p>
                A class is a way of writing code by grouping certain code into two main parts: <b>Properties</b> and <b>Methods</b>.
                The following is an example diagram of a class structure in Seme Framework.
              </p>

              <div class="table-responsive">
                <table class="table table-bordered table-fit-content">
                  <thead>
                    <tr>
                      <th>
                        [ACCESS_LEVEL] Class_Name
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        [ACCESS_LEVEL] <b><i>var</i></b> <span class="text-info">$property_name</span>;
                      </td>
                    </tr>
                    <tr>
                      <td>
                        [ACCESS_LEVEL] <b><i>function</i></b> <span class="text-success">method_name()</span>;
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>


              <h3>What is a class Property?</h3>
              <p>
                A class property is a place to store values of that class. In ordinary programming, a property is often called a variable.
              </p>
              <h4>Difference between a Property and a Variable</h4>
              <p>
                A property is a variable that belongs to the class itself.
                A variable inside a class, on the other hand, can only be used within a method of that class.
              </p>
              <p>
                Here is a code snippet showing the difference between a property and a variable.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/1" />

              <h3>What is a class Method?</h3>
              <p>
                A method contains a collection of code or logic in a class.
              </p>

              <h3 id="hak_akses_kelas">Access Levels of classes, properties, and methods</h3>
              <p>Classes, properties, and methods each have 3 types of <b>access level</b>:</p>
                <ol>
                  <li><b>Public</b></li>
                  <li><b>Private</b></li>
                  <li><b>Protected</b></li>
                </ol>
              <p>
                <b>Public access</b> can be accessed anywhere as long as the code is called.
                Public access is generally not written (declared) explicitly.
                So any class, property, or method without a public prefix is considered public.
              </p>
              <p>Example in code</p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/2" />

              <p>
                <b>Private access</b> can only be accessed inside that class.
                This access level is exclusive: code processing or values stored in a property cannot be changed from outside.
                Likewise, in a child class, a class, property, or method with private access cannot access its ancestor.
              </p>
              <p>Example in code:</p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/3" />
              <p>
                In Seme Framework, private access is prefixed with two underscores, for example <code>$__privateVariabel</code>.
              </p>

              <p>
                <b>Protected access</b> can only be accessed inside that class and its descendants. The difference from private access is that private access does not allow anyone to execute or change the properties and methods of that class.
              </p>

              <h3>Class Inheritance (<em>Inheritance</em>)</h3>
              <p>
                A class can be derived or inherited so that property values and method logic do not have to be rewritten.
                By using inheritance, Seme Framework shortens the process of building an application,
                because some code that holds certain logic can simply be reused.
                This reuse of existing code is called Inheritance.
              </p>

              <h4>How to derive a class</h4>
              <p>
                To derive a class from Seme Framework, use the <code>extends</code> keyword.
                The <code>extends</code> keyword refers to the name of the class that becomes its parent (<em>Parent Class</em>).
              </p>

              <h4>
                Inheritance coding example in Seme Framework.
              </h4>
              <p>
                Seme Framework has a <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class, which is built to be reusable.
              </p>
              <p>
                The following is an example of the <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class that already exists in Seme Framework and will become the parent class of the <code>Home</code> class.
                Please try to understand this partial code snippet.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/4" />

              <p>
                Then the <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class is derived into the <code>Home</code> class to display the home page using Seme Framework.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-mvc/5" />

              <h3>The <code>$this</code> code</h3>
              <p>
                When <code>$this</code> is written inside a controller class, it refers to that controller class.
                Likewise, inside a model class it refers to that model class.
                The <code>$this</code> code can have many meanings depending on where it is written.
                This is called contextual code writing:
                <code>$this</code> depends on the position where the code is written.
              </p>
              <p>
                In this explanation we focus on the <code>Home</code> class and the <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class, as shown in the code snippets above.
                The <code>$this</code> context in the example above refers to a <b>method</b> or <b>property</b> in either the <code>Home</code> class or the <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink> class.
              </p>
              <p>
                Each <code>$this</code> will differ depending on the main class and the class it <code>extends</code>.
                What tells them apart is that it refers to a property when it is not followed by parentheses <code>()</code>,
                and to a method when it is followed by parentheses <code>()</code>.
              </p>
              <p>
                To make this clearer, let's look at examples of <code>$this</code> in 2 different contexts.
              </p>

              <h4>Example of <code>$this</code> in a Controller context</h4>
              <p>
                The following is a coding example in a Controller context.
              </p>

              <CodeSnippet src="4.0/tutorial/basic-mvc/6" />
              <p>
                In this example, the <code>$this-&#x3E;load</code> code refers to a method in <DocLink to="/4.0/controller/#SENE_Controller">SENE_Controller <i class="fa fa-window-restore"></i></DocLink>.
              </p>

              <h4>Example of <code>$this</code> in a Model context</h4>
              <p>
                The following is a coding example in a Model context
              </p>

              <CodeSnippet src="4.0/tutorial/basic-mvc/7" />
              <p>
                In the Model example, there are 2 <code>$this</code> usages.
              </p>
              <ol>
                <li>
                  <p>
                    The first <code>$this</code> refers to the <code>$db</code> property inside <code>SENE_Model</code>.
                  </p>
                  <p>
                    The <code>$db</code> property does not exist in the <code>B_User_Model</code> class because it lives in <code>SENE_Model</code>.
                  </p>
                  <p>
                    The <code>$db</code> property in turn refers to the <code>SENE_MySQLi_Engine</code> class.
                    So <code>SENE_Model</code> has a <code>$db</code> property that holds <code>SENE_MySQLi_Engine</code>.
                  </p>
                  <p>
                    Likewise, for <code>$this-&#x3E;db-&#x3E;insert</code>, the code lives inside <code>SENE_MySQLi_Engine</code>, not inside the <code>SENE_Model</code> class.
                  </p>
                  <p>&nbsp;</p>
                </li>
                <li>
                  <p>
                    The second <code>$this</code>, in <code>$this-&#x3E;nama_tabel</code>, refers to the <code>$nama_tabel</code> property inside the <code>B_User_Model</code> class. We can see its code too, because it is in the same class.
                  </p>
                  <p>
                    So the <code>$nama_tabel</code> property does not exist in <code>SENE_Model</code> or <code>SENE_MySQLi_Engine</code>.
                  </p>
                </li>
              </ol>

              <div class="message is-info">
                <div class="message-body">
                  Learn more about routing on the <DocLink to="/4.0/uri_routing/">URI Routing</DocLink> page
                </div>
              </div>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/tutorial/basic-php/" class="btn">
              <i class="fa fa-chevron-left"></i>
              Basic PHP
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/tutorial/basic-routing/" class="btn">
              Basic Routing
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'MVC Basics',
  description: 'Learn the MVC concept tutorial and how to structure code in Seme Framework 4',
  name: 'Seme Framework 4 Tutorial'
}
</script>
