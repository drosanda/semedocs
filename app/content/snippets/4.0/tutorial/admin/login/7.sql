insert into `a_pengguna`(
  id,
  username,
  password,
  created_at,
  updated_at)
values(
  null,
  'mimind',
  md5('admin123*'),
  NOW(),
  null
);
