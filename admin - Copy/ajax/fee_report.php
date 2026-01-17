<?php
// Database connection (replace with your own credentials)
include('../include/config.php');


$request = $_REQUEST;
// ✅ Get active printer page
$printer_page = "receipt.php"; // default
$printer_sql = "SELECT page FROM master_printer WHERE status='Active' LIMIT 1";
$printer_res = mysqli_query($conn, $printer_sql);
if ($printer_res && mysqli_num_rows($printer_res) > 0) {
    $printer_row = mysqli_fetch_assoc($printer_res);
    $printer_page = $printer_row['page'];
}

// ✅ Safe handling of dates
$start_date = $request['start_date'] ?? '';
$end_date   = $request['end_date'] ?? '';
$col = array(
    0 => 'transaction_date',
);  


$sql = "SELECT * FROM fee_transactions WHERE 1";
if($start_date != ''){
    if ($start_date && $end_date) {
        $sql .= " AND DATE(`transaction_date`) BETWEEN '$start_date' AND '$end_date'";
    }elseif ($start_date){
        $sql .= " AND DATE(`transaction_date`)  = '$start_date' ";    
    }else{
        $sql .= " AND DATE(`transaction_date`)  = '$end_date' ";
    }
}else{
    $sql .= " AND DATE(`transaction_date`) = CURDATE()";
} 

$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT * FROM fee_transactions WHERE 1";
if($start_date != ''){
    if ($start_date && $end_date) {
        $sql .= " AND DATE(`transaction_date`) BETWEEN '$start_date' AND '$end_date'";
    }elseif ($start_date){
        $sql .= " AND DATE(`transaction_date`)  = '$start_date' ";    
    }else{
        $sql .= " AND DATE(`transaction_date`)  = '$end_date' ";
    }
}else{
    $sql .= " AND DATE(`transaction_date`) = CURDATE()";
} 
if(!empty($request['search']['value'])){
    $sql.=" AND admission_number LIKe '%".$request['search']['value']."%' ";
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
            $subdata[]=$row['admission_number'];
            $subdata[]='<a href="'.$printer_page.'?txn_no='.$row['transaction_id'].'" 
                    name="transaction_no" 
                    id="'.$row['transaction_id'].'">'.$row['transaction_id'].'</a>';
            $subdata[]=$row['transaction_date'];
            $subdata[]=$row['total_amount'];
            $subdata[]=$row['amount_paid'];
            $subdata[] = $row['dues'];
             // ✅ Initialize actions
    $actions = '';
            // $actions ='<button name="view" data-id="'.$row['class_id'].'" class="btn btn-xs update btn-primary view-btn" data-toggle="modal" data-target="#viewClassModal"><i class="fas fa-eye"></i></button>&nbsp;';
            // $actions .= ' <button name="update" data-id="'.$row['class_id'].'" class="btn btn-xs update btn-warning update-btn" data-toggle="modal" data-target="#updateClassModal"><i class="fas fa-edit"></i></button>&nbsp;';
            $actions .= ' <button id="delete" class="btn btn-xs btn-danger" data-id="' . $row['id'] . '"><i class="fa fa-trash" aria-hidden="true"></i></button>';

            $subdata[] = $actions;

    //             $actions ='<a href="view_book.php?id='.urlencode($row['id']).'" name="view" id="'.$row['id'].'" class="btn btn-xs update btn-primary"><i class="fas fa-eye"></i></a>&nbsp;';
    // if ($role != 'subadmin') {
    //     $actions .= '<a href="update_book.php?id=' . $row['id'] . '" name="update" id="' . $row['id'] . '" class="btn btn-xs update btn-warning"><i class="fas fa-edit"></i></a>&nbsp;';
    //     $actions .= '<a href="#" type="button" id="delete" class="btn btn-xs btn-danger" data-id="' . $row['id'] . '"><i class="fa fa-trash" aria-hidden="true"></i></a>';
    // }
    // $subdata[] = $actions;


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



