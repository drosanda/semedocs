<template>
  <h1 class="">Seme Email Library</h1>
  <p>The <code>Seme_Email</code> library purpose is for sending email from Seme Framework. Seme Email has HTML email template for dynamic content of html.</p>

  <h2>Class Structure</h2>
  <p>Here is the Structure of Seme Email Class.</p>
  <CodeSnippet src="4.0/library/seme_email/1" />
  <hr>

  <h2>Basic Usage</h2>
  <p>
    You can put library loader in constructor of controller or on each method in your controller.
    To use the Seme Email library, you can add a few lines of code to a controller in the Seme Framework. 
    The following is a basic example of implementing the Seme Email code in a Controller.
    Please create a new file under <code>app/controller</code> named it <code>emailregister.php</code>, then copy paste this HTML code below into that file.
  </p>
  <CodeSnippet src="4.0/library/seme_email/2" />
  <p>To run the process of sending email, you can simply call this class via the browser. Example: http://localhost/seme_framework/emailregister.</p>
  <h3>From Method</h3>
  <p>This method mandatory for declare origin of email. Required two parameter, first parameter is email and the second parameter is name of sender.</p>
  <h3>Subject Method</h3>
  <p>This method mandatory for declare title of email. Required one parameter contained about your summary.</p>
  <h3>To Method</h3>
  <p>This method mandatory for declare target of email. Required two parameter, first parameter is email and the second parameter is name of sender. Can be called more than once for sending multiple email address.</p>
  <h3>Template Method</h3>
  <p>
    This method only required if you one to create html formatted email. Default location about this file is in <code>kero/lib/seme_email/template</code>. 
    You can replace the string by using replacer method for creating dynamic email. Here is the example of HTML email template:
  </p>

  <CodeSnippet src="4.0/library/seme_email/3" />
  <p>On HTML script above, we can see the <b>&#123;&#123;first_name&#125;&#125;</b> code. You can replace this string with real name through the script.</p>
  <h3>Replacer Method</h3>
  <p>This method allow replacing string on email template with coding. Here is the example:</p>

  <CodeSnippet src="4.0/library/seme_email/4" />
  <p>If this example combined with email template above, you can send email with <b>&#123;&#123;first_name&#125;&#125;</b> replaced by <b>Agus Setiawan</b>.</p>
  <h3>Flush method</h3>
  <p>Use this method for clearing assigned properties used before.</p>
  <hr />
  <h2>Special Notes</h2>
  <p>Please makes more attention if you want to send email by following community guidance for email usage. If your email always sent to spam, you have to use real domain and real working email.</p>
  <p>Google has completed guide for email usage. Here is the quick explanation:</p>
  <ul>
    <li>Always put Subject on email.</li>
    <li>Body or main content email consist of greetings, main content, and footer.</li>
    <li>Avoid attachment.</li>
    <li>For default purpose always use noreply@example.com, adjust example.com to your domain.</li>
    <li>For money related email content use finance@example.com and makes sure the email is active.</li>
    <li>For marketing purpose please use real name of marketing such as adry@example.com and makes sure the email is active can be replied.</li>
  </ul>
</template>

<script>
export const meta = {
  title: 'Seme_Email Library',
  description: 'Learn more about Seme_Email Library on Seme Framework version 4.0'
}
</script>
