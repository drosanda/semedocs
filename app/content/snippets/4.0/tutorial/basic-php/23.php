// Example of compound branching logic
$transaction_status = 'success';
if($transaction_status == 'success'){
  echo 'Transaction Status: Success';
}elseif($transaction_status == 'failed'){
  echo 'Transaction Status: Failed';
}else{
  echo 'Transaction Status: Unknown';
}

//the code above can be read as follows:
// there is a variable $transaction_status holding the STRING value 'success';
// Is variable $transaction_status equal to the STRING 'success' ?
// if true, run the command echo 'Transaction Status: Success';
// Is variable $transaction_status equal to the STRING 'failed' ?
// if true, run the command echo 'Transaction Status: Failed';
// otherwise (if it matches neither the if nor the elseif criteria)
// run echo 'Transaction Status: Unknown';
