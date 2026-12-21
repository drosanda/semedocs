UPDATE
  `d_order`
SET
  title = "This is new title of this blog!",
  revision_count = `revision_count`+1
WHERE
  `id` = 1;
