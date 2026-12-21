<template>
              <h1 class="">PHP Crash Course</h1>
              <p>
                Seme Framework is built using the PHP programming language.
                Here, you will learn the basics of PHP that are used to write code with Seme Framework.
              </p>
              <h2>Official PHP Reference</h2>
              <p>
                For complete reading about the PHP programming language, visit its official site <a href="https://php.net/">PHP.NET <i class="fa fa-external-link"></i></a>, which is available in English.
              </p>
              <h2>Purpose of the PHP Crash Course on the Seme Framework Documentation website</h2>
              <p>
                The ultimate goal of this PHP Crash Course Tutorial is for programmers to be able to read code in their own words.
                Once you can read code in your own words, you can move on to the next Tutorial.
              </p>

              <h2>Basic PHP code syntax</h2>
              <p>
                The PHP programming language was developed from the C language, which means almost all components of C are found in PHP.
                However, PHP has progressed a lot since then, so it now differs slightly from its predecessor.
              </p>
              <p>
                PHP code ends with a semicolon (<code>;</code>) for every statement.
                After the semicolon (<code>;</code>), the code usually continues on a new line to make it easier to read.
                Most PHP is written in lowercase (<b>Lowercase</b>), except for certain names.
              </p>
              <h3>Getting Started with PHP Coding</h3>
              <p>
                PHP code starts or opens with the tag <code>&#x3C;?php</code> and ends or closes with <code>?&#x3E;</code>.
                However, PHP code no longer needs to be closed at the end of a PHP page, <b>unless</b> you want to output something other than PHP.
                With the opening and closing tags, PHP can be mixed directly with HTML so that parts of the page can come from PHP.
                For more details, see this code snippet example.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/1" />

              <h3>Writing Comments in PHP</h3>
              <p>
                Writing comments or notes while coding is very important.
                These notes help programmers remember the full meaning of a piece of code.
                Comments are not processed by PHP and will not cause an ERROR as long as they stay inside the comment body.
              </p>

              <h4>Writing Single-line Comments</h4>
              <p>
                In PHP, comments can be written line by line.
                To write a single-line comment, just type <code>//</code> (two slashes) on the line you want to comment out.
                Example code for writing comments.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/2" />

              <h4>Writing Block Comments</h4>
              <p>
                In PHP, comments can be written for many lines or a block at once.
                To write a block comment, the opening is <code>/**</code> and the closing is <code>*/</code>.
                Example code for writing block comments.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/3" />

              <h3>The right-hand rule</h3>
              <p>
                PHP uses the right-hand rule.
                Values are assigned from right to left. For example, in <code>$a = $b</code>, <code>$a</code> will hold <code>$b</code>, not the other way around.
                This concept applies to assigning a value to a <b>variable</b> or to a <b>property</b> within a class scope.
              </p>
              <p>
                Below is example code that demonstrates the right-hand rule.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/4" />

              <h3>Built-in functions (<em>Built-in functions</em>)</h3>
              <p>
                Like other programming languages, PHP has a fairly complete set of built-in functions.
                These built-in functions speed up applying logic when writing code because they already do part of the work for you.
                Functions are usually recognizable by the trailing parentheses; for example, <code>strtoupper()</code> is a built-in function that converts a string to all uppercase.
              </p>
              <h3>Built-in variables (<em>Built-in variables</em>)</h3>
              <p>
                Like other programming languages, PHP has a fairly complete set of built-in variables.
                Coders typically use these built-in variables to get values that already exist in the system.
                They can also be used to change existing values or even add new ones.
              </p>
              <h3>Scope</h3>
              <p>
                PHP has scope for both functions and variables.
                Scope has two purposes:
              </p>
              <ol>
                <li><b>Loosen</b> a variable or function so it can be used anywhere.</li>
                <li><b>Restrict</b> a variable or function so it is <b>not mixed up</b> with other variables or functions.</li>
              </ol>
              <h4>Global scope</h4>
              <p>
                Global scope is a way to loosen a variable or function so it can be used anywhere.
                The downside is that name collisions may occur between functions or variables with the same name.
                When a function name collides, it usually causes an error.
                When a variable name collides, it usually does not cause an error.
                However, the contents or value held by that variable may change.
              </p>
              <div class="message is-warning">
                <div class="message-body">
                  <p><b>Warning!</b></p>
                  <p>
                    A side effect of having many variables in the global scope is that it can make things <em>slow</em>.
                  </p>
                </div>
              </div>
              <p>
                Another downside of global scope is when the values stored in the variable are very large.
                For example, an array variable holding a huge amount of data will slow things down.
              </p>
              <p>
                An example of a function with global scope is the <code>strtoupper()</code> function from the previous example.
              </p>
              <p>
                Meanwhile, an example of a global variable is <code>$_POST</code>, which holds the values sent through an <code>HTML FORM</code>.
              </p>
              <h4>Class scope</h4>
              <p>
                PHP also has a <code>class</code> scope, which we commonly call class access rights. There are 3 access rights used in a class: <code>Public</code>, <code>Private</code>, and <code>Protected</code>.
              </p>
              <p>
                Classes are discussed further in the <b>Basic MVC</b> Tutorial (after this tutorial).
              </p>
              <h4>Local scope</h4>
              <p>
                In a local scope, such as inside a function body or a class method, neither variables nor functions can be accessed from outside that code body.
              </p>
              <p>
                To make the difference in local scope clearer, see this code snippet.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/5" />
              <p>
                An example of the scope difference when coding class methods will be covered in the <b>Basic MVC</b> Tutorial (after this tutorial).
              </p>

              <h2>Data Types</h2>
              <p>
                Data types, or kinds of data storage, in PHP do not need to be declared explicitly.
                Even so, PHP still recognizes several data types such as integer, float, string, boolean, array, object, mixed, and others.
              </p>

              <h3>INT or INTEGER</h3>
              <p>
                <code>int</code> or <code>integer</code> stores whole numbers without fractions, from negative to positive, such as 0, -1, 2, 1000, -781 and so on.
                In PHP, integer is simply written as <code>int</code> in lowercase.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/6" />

              <h3>Float</h3>
              <p>
                <code>float</code> is a data type for storing whole numbers and fractions, from negative to positive. The decimal separator is a <b>dot (.)</b>, not a <u>comma (,)</u>. Examples are <code>0.99</code>, <code>-2.75</code>, <code>0.00</code>, <code>1.10009</code> and others.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/7" />

              <h3>String</h3>
              <p>
                <code>string</code> is a data type for storing letters and numbers. It is usually written enclosed in single quotes (&#x27;) or double quotes (&#x22;). Examples are <code>&#x22;Ruli&#x22;</code>, <code>&#x27;Sandi&#x27;</code>, <code>&#x27;Friday\&#x27;s&#x27;</code>, <code>&#x22;mom said, \&#x22;come home soon\&#x22;&#x22;</code> and others.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/8" />

              <h3>Boolean</h3>
              <p>
                <code>bool</code> or <code>boolean</code> has only two values, 1 and 0. It can also be expressed as <code>TRUE</code> for the value 1 or <code>FALSE</code> for the value 0.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/9" />

              <h3>Array</h3>
              <p>
                <code>array</code> is a data type that can hold many items. It can consist of many integers, called an <b>Array of Integer</b>, an array containing arrays is called an <b>Array of Array</b>, an array containing objects is called an <b>Array of Object</b>, and so on.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/10" />

              <h4>How to code an array</h4>
              <p>
                To create an <code>array</code>, first the <code>variable</code> must be assigned with the <code>array()</code> function.
                Then, to add items to the <code>array</code> inside the <code>variable</code>, use square bracket notation after the variable name. For more clarity, see the previous code snippet.
              </p>

              <h4>The <b>SECRET</b> of how an <code>array</code> can store many values</h4>
              <p>
                To be able to store many values, there is of course a <b>SECRET</b>.
                In PHP, an <code>array</code> consists of 2 parts, the <code>key</code> and the <code>value</code>.
              </p>
              <p>
                Array <code>keys</code> in PHP start from <code>0</code> and keep increasing as <b>values are added</b> to the array, like <code>0, 1, 2, 3, ..., 990</code> and so on.
                Even so, PHP does not restrict array keys to numbers; array keys can also be letters and underscores.
              </p>
              <p>
                For more detail, see the code snippet example below.
              </p>

              <CodeSnippet src="4.0/tutorial/basic-php/11" />

              <h4>How to read an array</h4>
              <p>
                To read an <code>array</code>, make sure the <code>array</code> has been filled.
                Once it is filled, each value will have a key.
                This key is what we need to read the array.
                We will try to display an array value with the <code>echo</code> function
              </p>

              <CodeSnippet src="4.0/tutorial/basic-php/12" />

              <h4>How to find out all the keys and values of an array</h4>
              <p>
                The proper way to find out the values and keys of an array is to use a looping technique.
                Looping will be covered later on this tutorial page, after logic and branching.
                So keep reading and try to understand this whole article first.
              </p>
              <p>
                Finding out array keys in Seme Framework is easy: just call the <code>dd()</code> function inside a view, model, or controller of Seme Framework.
                The <code>dd</code> function is not a built-in PHP function, but a built-in function of Seme Framework.
                Read more about the <DocLink to="/4.0/globals/" target="_blank"> DD() function <i class="fa fa-external-link"></i></DocLink>.
              </p>

              <CodeSnippet src="4.0/tutorial/basic-php/13" />

              <h3>Object</h3>
              <p>
                <code>object</code> is a data type made of properties and methods. The properties and methods of an object depend on the class the object is created from. Objects will be covered in the next tutorial on MVC.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/14" />

              <h4>How to code an object</h4>
              <p>
                To create an <code>object</code>, first the <code>variable</code> must be assigned with the keyword <code>new</code> followed by the class <code>stdClass()</code>.
                Then, to add items to the <code>object</code> inside the <code>variable</code>, use arrow notation (-&#x3E;) after the variable name. For more clarity, see the previous code snippet.
              </p>

              <h4>The <b>SECRET</b> of how an <code>object</code> can store many values</h4>
              <p>
                Just like an array, to be able to store many values an object has its <b>SECRET</b>.
                And the secret is the same, the <code>key</code> and the <code>value</code>.
              </p>
              <p>
                But object keys cannot be incremented automatically like in an array.
                Because an object key cannot start with a digit; it can only start with a letter, followed by digits and underscores.
                So like it or not, the keys of an object must always be named explicitly.
                For more clarity, see the previous code snippet.
              </p>

              <h4>How to read an object</h4>
              <p>
                To read an <code>object</code>, make sure the <code>object</code> has been filled.
                Once it is filled, each value will have a key.
                This key is what we need to read the object.
                We will try to display an object value with the <code>echo</code> function
              </p>

              <CodeSnippet src="4.0/tutorial/basic-php/15" />

              <h4>How to find out all the keys and values of an object</h4>
              <p>
                Finding out object keys in Seme Framework is easy: just call the <code>dd()</code> function inside a view, model, or controller of Seme Framework.
                The <code>dd</code> function is not a built-in PHP function, but a built-in function of Seme Framework.
                Read more about the <DocLink to="/4.0/globals/" target="_blank"> DD() function <i class="fa fa-external-link"></i></DocLink>.
              </p>

              <CodeSnippet src="4.0/tutorial/basic-php/16" />

              <h3>Mixed</h3>
              <p>
                <code>mixed</code> is a special data type that exists only in PHP. This data type allows being assigned any data type. For example a <code>string</code> can then be overwritten with an <code>int</code> and so on.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/17" />
              <div class="message is-info">
                <div class="message-body">
                  <p><b>Good to know</b></p>
                  <p>
                    In other programming languages, once a variable has a declared data type, say INT, assigning a value other than INT causes an ERROR.
                  </p>
                  <p>
                    That is one of the reasons PHP has this mixed data type.
                  </p>
                </div>
              </div>

              <h2>Variables</h2>
              <p>
                After getting to know data types, we will learn about variables.
                In programming, a variable is a place to store a value.
                You can think of a variable as a glass that has a name and can be filled with a certain value.
                That value will have a kind or data type.
                Meanwhile, variable names in the PHP programming language start with a dollar sign, <code>$</code>.
                For more detail, let us look at the code example below.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/18" />
              <p>
                A variable name must not start with a digit; it can only start with a letter, after which digits can be added.
                For examples of <b>incorrectly written variables</b>, see the code below.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/19" />
              <p>
                A variable name must not start with a digit; it can only start with a letter, after which digits can be added.
                Also, special characters other than the underscore must not be used when creating a variable.
              </p>

              <h2>Operators</h2>
              <p>
                In the PHP programming language there is something called an operator.
                Operators are usually used for <b>Mathematical</b> operations, such as addition, subtraction, division, multiplication, and modulus.
              </p>
              <h3>Operator +</h3>
              <p>
                The plus operator is used for addition.
                In PHP, the addition operator uses the same symbol as in regular mathematics, the plus sign (+).
              </p>
              <h3>Operator -</h3>
              <p>
                The minus operator is used for subtraction.
                In PHP, the subtraction operator uses the same symbol as in regular mathematics, the minus sign (-).
              </p>
              <h3>Operator /</h3>
              <p>
                The divide operator is used for division.
                In PHP, the division operator uses the same symbol as in regular mathematics, the division sign (/).
              </p>
              <h3>Operator *</h3>
              <p>
                The multiply operator is used for multiplication.
                In PHP, the multiplication operator uses a symbol different from regular mathematics, the asterisk / <b>wildcard</b> (*).
              </p>
              <h3>Operator %</h3>
              <p>
                The modulus operator is used to calculate the remainder of a division.
                In PHP, the modulus operator uses a symbol different from regular mathematics, the percent sign (%).
                This operator is usually used to determine odd and even rows for table colors, because any number taken modulo 2 yields only 1 or 0.
                The value 1 is for odd rows because the remainder is 1, while the value 0 is for even rows because the number is evenly divisible by 2.
              </p>
              <p>
                Below is example code for each operator.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/20" />
              <h3>Operator for Strings</h3>
              <p>
                The String data type has a special operator, the dot (.).
                This operator is used to join 2 or more strings.
                See the code example for more detail.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/21" />

              <h2>Branching Logic</h2>
              <p>
                Branching logic is usually used to compare values.
                These values can come from variables, or you can compare literal values directly.
              </p>
              <h3>Operators in branching logic</h3>
              <p>
                The operators in branching logic, also called <b>Comparison Operators</b>, are provided by PHP for use in branching logic. They are:
              </p>
              <ol>
                <li>
                  <code>$a == $b</code> means $a is equal to $b.
                </li>
                <li>
                  <code>$a != $b</code> means not equal to.
                </li>
                <li>
                  <code>$a &#x3E; $b</code> $a is greater than $b.
                </li>
                <li>
                  <code>$a &#x3E;= $b</code> $a is greater than or equal to $b.
                </li>
                <li>
                  <code>$a &#x3C; $b</code> $a is less than $b.
                </li>
                <li>
                  <code>$a &#x3C;= $b</code> $a is less than or equal to $b.
                </li>

              </ol>
              <p>
                Example code for comparing values from variables and literal values, along with how to read it.
              </p>
              <CodeSnippet src="4.0/tutorial/basic-php/22" />

              <div class="message is-info">
                <div class="message-body">
                  <p><b>Position of the equals sign (<code>=</code>)</b></p>
                  <p>
                    The equals sign is always at the far right, after the less than (<code>&#x3C;</code>) or greater than (<code>&#x3E;</code>) sign.
                  </p>
                </div>
              </div>

              <h3>Branching logic with more than one branch (Compound branching logic)</h3>
              <p>
                Below is an example of branching logic with more than one branch.
              </p>

              <CodeSnippet src="4.0/tutorial/basic-php/23" />

            <h3>Branching logic with more than one condition</h3>
            <p>
              Below is an example of branching logic with more than one condition.
            </p>

            <CodeSnippet src="4.0/tutorial/basic-php/24" />

            <h2>Loops</h2>
            <p>
              Loops are something that must be studied intensively.
              Because loops are always used to display data from arrays.
              The ones used most often in Seme Framework are only 2, foreach and for.
              Everything pulled from a model in Seme Framework is usually an array of objects.
              So you need to understand well how loops are used.
            </p>

            <h3>Looping with Foreach</h3>
            <p>
              Looping with foreach is the simplest and easiest loop to use.
              Why is it simple and easy? You will find out when we discuss looping with for.
            </p>
            <p>
              Below is example code for traversing an array with foreach.
            </p>
            <CodeSnippet src="4.0/tutorial/basic-php/25" />

            <h3>Looping with For</h3>
            <p>
              A for loop can be used to traverse the contents of an array variable.
              However, using a for loop has requirements: the length of the keys of the variable to be looped over must already be known.
              The next requirement is that the keys must be integer keys.
            </p>
            <p>
              Below is example code for traversing an array with for.
            </p>

            <CodeSnippet src="4.0/tutorial/basic-php/26" />



            <h3>Looping with Foreach using array keys</h3>
            <p>
              Below is example code for traversing an array with foreach, but reading the array through its array keys.
            </p>
            <CodeSnippet src="4.0/tutorial/basic-php/27" />

            <h2>Conclusion</h2>
            <p>
              This tutorial has thoroughly explained how to write basic code using PHP.
              If something is unclear, this page may need to be read repeatedly until you understand it.
            </p>

  <div class="nav-bottom">
        <div class="nav-bottom-left">
          <DocLink to="/4.0/tutorial/" class="btn">
            <i class="fa fa-chevron-left"></i>
            Tutorial
          </DocLink>
        </div>
        <div class="nav-bottom-right">
          <DocLink to="/4.0/tutorial/basic-mvc/" class="btn">
            Basic MVC
            <i class="fa fa-chevron-right"></i>
          </DocLink>
        </div>
      </div>
</template>

<script>
export const meta = {
  title: 'PHP Crash Course',
  description: 'A crash course on basic PHP before using Seme Framework 4.',
  name: 'Seme Framework 4 Tutorial'
}
</script>
