# pindah ke folder XAMPP/htdocs
cd /Applications/XAMPP/htdocs

# cek folder seme_framework sudah ada atau belum
ls

# apbila belum ada, bisa dilewat perintah ini
# apabila sudah ada, hapus direktori seme_framework
rm -fr seme_framework

# download dari github melalui git
git clone git@github.com:drosanda/seme-framework.git seme_framework
