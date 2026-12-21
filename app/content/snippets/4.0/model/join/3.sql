-- result from executing D_Order_Model::getByOrderId(47) --
SELECT *
FROM `d_order` dor
LEFT JOIN d_order_detail dod
  ON dor.id = dod.d_order_id
WHERE dod.`id` = 47;

-- result from executing D_Order_Model::getDetailJasaForDrDashboard() --
SELECT *
FROM `d_order` dor
JOIN d_order_detail dod
  ON dor.id = dod.d_order_id
LEFT JOIN c_produk cp
  ON cp.id = dod.c_produk_id
WHERE
  dod.`utype` = "order_selesai"
  AND cp.utype IS NULL
  AND dor.sdate IS NOT NULL;
