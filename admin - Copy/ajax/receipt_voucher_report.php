<?php
// Database connection (replace with your own credentials)
include('../include/config.php');

//$id=$_SESSION['id'];
$request=$_REQUEST;
$start_date = $request['start_date'] ?? '';
$end_date   = $request['end_date'] ?? '';
$col =array(
    0  =>  'receipt_voucher_id',
);  //create column like table in database
$sql = "SELECT * FROM `receipt_voucher` WHERE 1";
if($start_date != ''){
    if ($start_date && $end_date) {
        $sql .= " AND DATE(`created_at`) BETWEEN '$start_date' AND '$end_date'";
    }elseif ($start_date){
        $sql .= " AND DATE(`created_at`)  = '$start_date' ";    
    }else{
        $sql .= " AND DATE(`created_at`)  = '$end_date' ";
    }
}
$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT * FROM `receipt_voucher` WHERE 1 ";
if($start_date != ''){
    if ($start_date && $end_date) {
        $sql .= " AND DATE(`created_at`) BETWEEN '$start_date' AND '$end_date'";
    }elseif ($start_date){
        $sql .= " AND DATE(`created_at`)  = '$start_date' ";    
    }else{
        $sql .= " AND DATE(`created_at`)  = '$end_date' ";
    }
}
if(!empty($request['search']['value'])){
    $sql.=" AND payer_name LIKE '%".$request['search']['value']."%' ";
    // $sql.=" OR Employee_ID = '".$request['search']['value']."' ";
    // $sql.=" OR emp_name Like '%".$request['search']['value']."%' ";
    // $sql.=" OR email Like '%".$request['search']['value']."%' ";
    // $sql.=" OR mobile_number Like '%".$request['search']['value']."%' ";
    // $sql.=" OR gender Like '%".$request['search']['value']."%' ";
    // $sql.=" OR dob Like '%".$request['search']['value']."%' ";
    // $sql.=" OR passing_year Like '%".$request['search']['value']."%' ";
    // $sql.=" OR status Like '%".$request['search']['value']."%' ";
    // $sql.=" OR passing_year Like '%".$request['search']['value']."%' ";
    // $sql.=" OR created_at Like '%".$request['search']['value']."%' ";
}  
$query=mysqli_query($conn,$sql);
$totalData=mysqli_num_rows($query);

//Order
$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".
    $request['start']."  ,".$request['length']."  ";
$query=mysqli_query($conn,$sql);
$data=array();
 $i=1;

    while($row=mysqli_fetch_assoc($query)){
        $subdata=array();
            $subdata[]="$i";
            $subdata[]='<a href="receipt_voucher_print.php?id='.$row['receipt_voucher_id'].'" name="transaction_no" id="'.$row['receipt_voucher_id'].'">'.$row['voucher_no'].'</a>';
            $subdata[]=$row['payer_name'];
            $subdata[]=$row['amounts'];
            $subdata[] = date("d-m-Y", strtotime($row['voucher_date']));

        $i++;
        $data[]=$subdata;
    }
$json_data=array(
    "draw"              =>  intval($request['draw']),
    "recordsTotal"      =>  intval($totalData),
    "recordsFiltered"   =>  intval($totalFilter),
    "data"              =>  $data
);
echo json_encode($json_data);
?>



