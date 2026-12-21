<template>
              <h1 class="">Database Connection Configuration</h1>
              <p>
                Seme Framework has the ability to open direct connections to database applications such as MySQL or Maria DB through the MySQLi extension. 
                Database connection settings are in app/config/development.php in the $db array, which consists of 7 setting keys.
              </p>

              <h2>$db['host']</h2>
              <p>
                The hostname or IP Address value of database server connection.
              </p>

              <h2>$db['user']</h2>
              <p>
                The user value of database server connection.
              </p>

              <h2>$db['pass']</h2>
              <p>
                The password value of database server connection.
              </p>

              <h2>$db['name']</h2>
              <p>
                The name of database using by database server connection.
              </p>

              <h2>$db['port']</h2>
              <p>
                The connection port used by database server connection. Default value is <code>$db[&#x27;port&#x27;] = &#x27;3306&#x27;;</code>.
              </p>

              <h2>$db['charset']</h2>
              <p>
                The character set or encoding used for database connections. This setting is very important, especially for multibyte data storage, such as storing Arabic or Japanese script. The contents of this key array can be <code>latin1</code> or <code>utf8mb4</code> according to the needs of the character settings.
              </p>

              <h2>$db['engine']</h2>
              <p>
                The framework database engine. In version 4 only <code>MySQLi</code> is available, so the default value is <code>$db[&#x27;engine&#x27;] = &#x27;mysqli&#x27;;</code>.
              </p>

              <hr>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/configuration/" class="btn">
              <i class="fa fa-chevron-left"></i>
              URL Configuration
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/configuration/url/" class="btn">
              URL Configuration
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Database Connection',
  description: 'Learn more about Database Connection Configuration of Seme Framework 4 through this documentation.'
}
</script>
