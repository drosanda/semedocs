#define index first if not yet
index index.php;
location / {
  #autoindex on;
  try_files $uri $uri/ /index.php?$args;
}
