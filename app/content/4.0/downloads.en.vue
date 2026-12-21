<template>
              <h1 class="">Download &amp; Install</h1>
              <p>
                There is two way for downloading Seme Fraemwork, download the <code>zip</code> file or using <code>git clone</code> via Github.
              </p>

              <h2>Using Github Github</h2>
              <p>
                At first, open <a href="https://github.com/drosanda/seme-framework" target="_blank">Seme Framework <i class="fa fa-external-link"></i></a> on github page.
                After that, click the <b>green</b> button labelled <code>code</code>.
              </p>
              <img width="2398" height="1584" src="/img/downloads/seme-framework-github-page.png" alt="Halaman Seme Framework di Gitub" />


              <h3 id="1">1. Download dan Install dengan File Zip</h3>
              <p>
                After clicking the <b>green</b> button, menu options will appear. Click the <code>Download ZIP</code> menu to download the ZIP file.
              </p>
              <img width="2556" height="1140" src="/img/downloads/seme-framework-github-download.png" alt="pilihan download Seme Framework di Github" />

              <br>
              <h4 id="1_1">1.1. Extract</h4>
              <p>
                Once downloaded, usually the file name is <code>seme-framework-master.zip</code>.
                 Find the downloaded file, then right click, select <code>extract</code> or <code>extract</code> to extract the contents of the file in the zip file.
              </p>

              <h5 id="1_1_a">1.1.a. Install on Windows using XAMPP</h5>
              <p>
                According to the requirements page, in this example we will use XAMPP.
                 Assume XAMPP is installed in drive <code>D:</code>.
                 So, for <code>extract</code> purposes the zip file is:
              </p>
              <CodeSnippet src="4.0/downloads/1" />
              <p>
                If there is no <code>seme_framework</code> folder, create it first. After that, extract the downloaded zip file into it.
              </p>

              <h5 id="1_1_b">1.1.b. Install on Mac using XAMPP</h5>
              <p>
                According to the requirements page, in this example we will use XAMPP.
                 Assume XAMPP is already installed, for the purpose of <code>extract</code> the zip file is:
              </p>
              <CodeSnippet src="4.0/downloads/2" />
              <p>
                If there is no <code>seme_framework</code> directory, create it first, then extract the downloaded zip file into it.
              </p>

              <h5 id="1_1_c">1.1.c. Install on Linux using XAMPP</h5>
              <p>
                According to the requirements page, in this example we will use XAMPP.
                 Assume XAMPP is already installed, for the purpose of <code>extract</code> the zip file is:
              </p>
              <CodeSnippet src="4.0/downloads/3" />
              <p>
                If there is no <code>seme_framework</code> directory, create it first, then extract the downloaded zip file into it.
              </p>

              <h3 id="2">2. Download and Install with Git</h3>
              <p>
                After the github page appears and click the green button, a URL will appear (<code><u><b><em>git@git..</em></b></u></code>).
                 Click on the icon next to the URL to do the <code>copy</code> process, so that later it can be <code>pasted</code> when executing the <code>git clone</code> command.
              </p>
              <img width="2556" height="1140" src="/img/downloads/seme-framework-github-download.png" alt="pilihan download Seme Framework di Github" />

              <br>

              <h4 id="2_1">2.1. for Windows</h4>
              <p>
                According to the requirements page, make sure <b>XAMPP</b> and <b>git</b> are installed on windows.
                 Assume XAMPP is installed in drive <code>D:</code>.
                 First of all open <code>CMD</code> or <code>CMDER</code> or another terminal application like <code>PowerShell</code>.
                 After that type the following command:
              </p>
              <CodeSnippet src="4.0/downloads/4" />

              <h5 id="2_2">2.2. for Mac</h5>
              <p>
                According to the requirements page, make sure <b>XAMPP</b> and <b>git</b> are installed on the Mac.
                 First open <code>terminal</code>, then after that type the following command:
              </p>
              <CodeSnippet src="4.0/downloads/5" />

              <h5 id="2_3">2.3 for Linux</h5>
              <p>
                According to the requirements page, make sure <b>XAMPP</b> and <b>git</b> are installed on Linux.
                 First open <code>terminal</code>, then after that type the following command:
              </p>
              <CodeSnippet src="4.0/downloads/6" />

              <h2>Running Test</h2>
              <p>
                To run the Seme Framework, please make sure Apache on XAMPP is running.
                 After that, open a web browser application such as Google Chrome or Firefox or Microsoft Edge.
                 Then fill in <code>localhost/seme_framework</code> in the address box of the web browser application.
                 If the results are the same as in the screenshot below, it means that the Seme Framework installation process has been completed.
              </p>

              <img width="660" height="294" src="/img/first-run.png" alt="using Seme Framework on Localhost with XAMPP" />


              <h2>Another Running Examples</h2>
              <p>
                Here is a list of working examples using the Seme Framework.
                You can clone or download by clicking on the following link:
              </p>
              <ul>
                <li><a href="https://github.com/drosanda/seme_adminhtml" target="_blank">Admin HTML template</a></li>
                <li><a href="https://github.com/drosanda/address-id-api" target="_blank">API Address Provider (ID)</a></li>
                <li><a href="https://github.com/drosanda/bank-id-api" target="_blank">API Address Provider (ID)</a></li>
                <li><a href="https://github.com/drosanda/seme_landing" target="_blank">Landing Page</a></li>
                <li><a href="https://github.com/drosanda/semesid" target="_blank">Sistem Informasi Desa</a></li>
              </ul>

  <div class="nav-bottom">
          <div class="nav-bottom-left">
            <DocLink to="/4.0/requirements/" class="btn">
            <i class="fa fa-chevron-left"></i>
              Requirements
            </DocLink>
          </div>
          <div class="nav-bottom-right">
            <DocLink to="/4.0/directory_structure/" class="btn">
              Directory Structure
              <i class="fa fa-chevron-right"></i>
            </DocLink>
          </div>
        </div>
</template>

<script>
export const meta = {
  title: 'Download and Install',
  description: 'Learn more about how to download and install Seme Framework 4'
}
</script>
