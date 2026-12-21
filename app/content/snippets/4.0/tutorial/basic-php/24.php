// Example of branching logic with more than one condition
$transaction_status = 'success';
$seller_active = 1;
if($transaction_status == 'success' && $seller_active == 1){
  echo 'Transaction Status: Success';
}elseif($transaction_status == 'success' && $seller_active == 0){
  echo 'Transaction Status: Success, but the seller is inactive. The money will be refunded within 2x24 hours';
}elseif($transaction_status == 'failed' && $seller_active == 1){
  echo 'Transaction Status: Failed';
}elseif($transaction_status == 'failed' && $seller_active == 0){
  echo 'Transaction Status: Failed';
}else{
  echo 'Transaction Status: Unknown';
}
