-- result from executing D_Blog_Model::getSearch('Seme Framework') --
SELECT *
FROM `d_blog` b
WHERE
  (
    `title` LIKE '%Seme Framework%'
    OR `content` LIKE '%Seme Framework%'
  )
  AND `is_published` = 1;
