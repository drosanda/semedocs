<template>
    <h1 class="">Seme Email</h1>
    <p>Seme Email adalah library untuk mengirim email dari Seme Framework. Seme Email memiliki template email HTML untuk konten dinamis html.</p>

    <h2>Struktur Class</h2>
    <p>Berikut ini adalah struktur kelas untuk Seme Email.</p>
    <CodeSnippet src="4.0/library/seme_email/1" />

    <hr>
    <h2>Cara menggunakan</h2>
    <p>Pertama kita harus memuat pustaka dengan menggunakan pustaka yang dimuat:</p>
    <p><code>$this-&#x3E;lib('seme_email');</code></p>
    <p>Anda dapat menempatkan pemuat perpustakaan di konstruktor pengontrol atau pada setiap metode di pengontrol Anda.</p>

    <h2>Penggunaan Dasar</h2>
    <p>
      Untuk pengunaan library Seme Email ini dapat dilakukan menambahkan beberapa baris kode pada sebuah controller di Seme Framework.
      Berikut ini adalah contoh dasar penerapan kode Seme Email pada sebuah Controller.
      Buatlah sebuah file PHP didalam <code>app/controller</code>, beri nama <code>emailregister.php</code>. Kemudian copy-paste kode HTML dibawah ini kedalam file tersebut.
    </p>

    <CodeSnippet src="4.0/library/seme_email/2" />
  <p>
    Untuk menjalankan proses kirim email, anda cukup memanggil class ini melalui browser. Contoh: <code>http://localhost/seme_framework/emailregister</code>.
  </p>

  <h2>Metode Kelas (Class Methods)</h2>
  <p>Seme Email memiliki beberapa metode dan properti yang dapat digunakan untuk mengirim email dengan baik.</p>
  <table class="table table-bordered">
    <tbody>
    <tr>
      <th>No</th>
      <th>Metode</th>
      <th>Keterangan</th>
    </tr>
    <tr>
      <td>1</td>
      <td><highlight-code lang="php">Seme_Email::from($from_email_address[, $name='']): Seme_Email</highlight-code></td>
      <td>Wajib</td>
    </tr>
    <tr>
      <td>2</td>
      <td><highlight-code lang="php">Seme_Email::to($to_email_address[, $name='']): Seme_Email</highlight-code></td>
      <td>Wajib</td>
    </tr>
    <tr>
      <td>3</td>
      <td><highlight-code lang="php">Seme_Email::subject($title_or_subject_email): Seme_Email</highlight-code></td>
      <td>Wajib</td>
    </tr>
    <tr>
      <td>4</td>
      <td><highlight-code lang="php">Seme_Email::text($ascii_text): Seme_Email</highlight-code></td>
      <td>Wajib</td>
    </tr>
    <tr>
      <td>5</td>
      <td><highlight-code lang="php">Seme_Email::html($html_content): Seme_Email</highlight-code></td>
      <td>Opsional</td>
    </tr>
    <tr>
      <td>6</td>
      <td><highlight-code lang="php">Seme_Email::send(): Seme_Email</highlight-code></td>
      <td>Wajib</td>
    </tr>
  </tbody>
  </table>
  <h3>From Method</h3>
  <p>Metode ini wajib untuk menyatakan asal email. Diperlukan dua parameter, parameter pertama adalah email dan parameter kedua adalah nama pengirim.</p>
  <h3>Subject Method</h3>
  <p>Metode ini wajib untuk menyatakan judul email.</p>

  <h3>To Method</h3>
  <p>Metode ini wajib untuk mendeklarasikan tujuan alamat email. Diperlukan dua parameter, parameter pertama adalah email dan parameter kedua adalah nama pengirim. Dapat dipanggil lebih dari satu kali untuk mengirim beberapa alamat email.</p>

  <h3>Template Method</h3>
  <p>
    Dengan template method, kita bisa membuat template email dengan HTML. Untuk melakukannya masuk ke directory <code>kero/lib/seme_email</code>.
    Kemudian setelah itu masuk ke directory <code>template</code>, jika belum ada buatlah terlebih dahulu. Setelah itu buat file baru bernama <code>account_register.php</code>.
    Kemudian isikan kode HTML dibawah ini kedalam file tersebut.
  </p>
  <CodeSnippet src="4.0/library/seme_email/3" />
  <p>Pada script HTML di atas, kita dapat melihat kode <b>&#123;&#123;full_name&#125;&#125;</b>. Anda dapat mengganti string ini dengan nama asli melalui skrip PHP dengan menggunakan replacer Method.</p>

  <h3>Replacer Method</h3>
  <p>Metode ini memungkinkan penggantian string pada template email dengan pengkodean. Berikut adalah contohnya:</p>

  <CodeSnippet src="4.0/library/seme_email/4" />
  <p>Jika contoh ini digabungkan dengan template email di atas, Anda dapat mengirim email dengan <b>&#123;&#123;full_name&#125;&#125;</b> diganti dengan <b>Agus Setiawan</b>.</p>
  <h3>Flush Metode</h3>
  <p>Gunakan metode ini untuk menghapus nilai dan properti yang telah ditetapkan yang digunakan sebelumnya.</p>
  <h3>Preview Metode</h3>
  <p>Gunakan metode ini untuk menampilkan ke layar email template yang telah di proses oleh library Seme Email.</p>
  <hr>
  <h2>Catatan Khusus</h2>
  <p>Mohon lebih diperhatikan jika ingin mengirim email dengan mengikuti panduan komunitas untuk penggunaan email. Jika email Anda selalu dikirim ke spam, Anda harus menggunakan domain asli dan email yang benar-benar berfungsi.</p>
  <p>Google telah menyelesaikan panduan untuk penggunaan email. Berikut penjelasan singkatnya:</p>
  <ul>
    <li>Selalu cantumkan Subjek di email.</li>
    <li>Body atau konten utama email terdiri dari salam, konten utama, dan footer.</li>
    <li>Hindari lampiran.</li>
    <li>Untuk tujuan default, selalu gunakan noreply@example.com, sesuaikan example.com dengan domain Anda.</li>
    <li>Untuk konten email terkait uang, gunakan finance@example.com dan pastikan email aktif.</li>
    <li>Untuk tujuan pemasaran harap gunakan nama asli pemasaran seperti adry@example.com dan pastikan email aktif dapat dibalas.</li>
  </ul>

  <h3>Error</h3>
  <p>Jika terjadi error dengan message: </p>
  <pre>
    Error
    File: C:\xampp\htdocs\sbp\karir\kero\lib\seme_email.php
    Line: 382
    Error: [2] mail(): Failed to connect to mailserver at "localhost" port 25, verify your "SMTP" and "smtp_port" setting in php.ini or use ini_set()
  </pre>

  <h4>Solusi dengan MailToDisk bawaan XAMPP (Windows)</h4>
  <p>Untuk menggunakan MailToDisk bawaan XAMPP, ikutilah langkah-langkah dibawah ini:</p>
  <p>1. Buka oleh Notepad++ file <code>C:\xampp\php\php.ini</code>.</p>
  <p>2. Cari <code>;sendmail_path =</code>, hapus titik koma pada awal sendmail_path.</p>
  <p>3. Kemudian isikan nilai pada sendmail_path menjadi <code>sendmail_path ="C:/xampp/mailtodisk/mailtodisk.exe"</code></p>
  <p>4. Setelah itu restart apache-nya, kemudian jalankan scriptnya kembali.</p>
  <p>5. Semua email akan tersimpan sebagai file di dalam <code>C:\xampp\mailoutput</code>.</p>

  <h4>Solusi dengan Postfix (linux dan mac)</h4>
  <p>Untuk menggunakan Postfix, ikutilah langkah-langkah dibawah ini:</p>
  <p>1. install terlebih dahulu postfix.</p>
  <p>2. Cari <code>;sendmail_path =</code>, hapus titik koma pada awal sendmail_path.</p>
  <p>3. Kemudian isikan nilai pada sendmail_path menjadi <code>sendmail_path ="sendmail -t -i"</code></p>
  <p>4. Setelah itu restart apache-nya, kemudian jalankan scriptnya kembali.</p>
  <p>5. Email akan terkirim selama tidak server tidak diblock oleh provider.</p>

  <div class="nav-bottom">
    <div class="nav-bottom-left">
      <DocLink to="/4.0/library/" class="btn">
      <i class="fa fa-chevron-left"></i>
        Library
      </DocLink>
    </div>
    <div class="nav-bottom-right">
      <DocLink to="/4.0/library/seme_log" class="btn">
        Seme_Log
        <i class="fa fa-chevron-right"></i>
      </DocLink>
    </div>
  </div>
</template>

<script>
export const meta = {
  title: 'Perpustakaan Seme Email',
  description: 'Pelajari selengkapnya tentang Perpustakaan (library) Seme_Email di Seme Framework versi 4.0.0'
}
</script>
