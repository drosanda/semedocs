<template>
              <h1 class="">Requirements</h1>
              <p>
                Seme Framework supports PHP version 8.3 to 8.5. Support for PHP 7 and older has been dropped. Also Seme Framework rely on MySQLi extension for database connection. So, Seme Framework will support all databases that supported by MySQLi extension.
              </p>
              <h2>Additional Requirements</h2>
              <p>
                For quick development, we recommend you to use <a href="https://www.apachefriends.org/download.html" target="_blank">XAMPP</a> for local server. And then [Visual Studio Code](https://code.visualstudio.com/download) as your IDE. and then [CMDER](https://cmder.app/) for command line emulator on Windows.
                And last <a href="https://git-scm.com/downloads" target="_blank">git</a> as repository manager.
              </p>
              <ul>
                <li>MySQLi</li>
                <li>JSON</li>
                <li>Session</li>
              </ul>
              <h2>Supported Database Engine</h2>
              <p>A database is required for most web application programming. Currently supported databases are:</p>
              <ul>
                <li>MySQL 5.1+ via the MySQLi drivers</li>
                <li>MariaDB version 5.5.x via the MySQLi drivers</li>
                <li>MariaDB version 10.x.x via the MySQLi drivers</li>
              </ul>
              <p>Since the framework requires the working connection to a MySQL database, it will not work unless you setup the database connection.</p>

              <h2>IDE or Text Editor</h2>
              <p>An IDE or Text Editor are required for implementing codes into Seme Framework. You can choose any IDE but Seme Framework was built by using:</p>
              <ul>
                <li><a href="https://notepad-plus-plus.org/downloads/">Notepad++</a> Simple Text editor but with better features</li>
                <li><a href="https://atom.io/">Atom</a> Hackable Text editor</li>
                <li><a href="https://code.visualstudio.com/download">VSCode</a> Lighter if compare to atom</li>
              </ul>

              <h2>Environments</h2>
              <p>Seme Framework running well by using this kind of environments:</p>
              <ul>
                <li><a href="https://www.apachefriends.org/download">XAMPP</a> for Mac, Linux, and Windows</li>
                <li><a href="https://hub.docker.com/r/drosanda/seme_webstack">Seme WebStack Docker Container</a></li>
                <li>Nginx with PHP-FPM 8.3 or newer running on Ubuntu/Debian</li>
              </ul>

              <h2>Optional Requirements</h2>
              <p>Seme Framework more powerful and flexible if also installing: </p>
              <ul>
                <li><a href="https://git-scm.com/downloads">GIT</a> for Mac, Linux, and Windows</li>
                <li><a href="https://cmder.net/">CMDER</a> Console / terminal emulator for Windows Only</li>
                <li><a href="https://ohmyz.sh/">Oh My ZSH</a> Console / terminal for Mac and Linux</li>
              </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/credits/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Credits
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/downloads/" class="btn">
              Download and Installation
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Requirements',
  description: 'Learn more about Requirements of Seme Framework 4 Documentation'
}
</script>
