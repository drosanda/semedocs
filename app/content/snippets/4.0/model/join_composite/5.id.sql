-- result from executing D_Sales_Model::getByOrderId(37) --
SELECT *
FROM `d_sales` dsl
INNER JOIN b_seller bs
  ON (
    dsl.nation_code = bs.nation_code
    AND dsl.b_seller_id = bs.id
  )
WHERE
  dsl.id = "37"
LIMIT 0, 1;
