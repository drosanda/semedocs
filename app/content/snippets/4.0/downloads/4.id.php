# pindah ke direktori D
D:

# pindah ke folder XAMPP/htdocs
cd /xampp/htdocs

# cek folder seme_framework sudah ada atau belum
dir /p

# apbila belum ada, bisa dilewat perintah ini
# apabila sudah ada, hapus folder seme_framework
rmdir seme_framework

# download dari github melalui git
git clone git@github.com:drosanda/seme-framework.git seme_framework
