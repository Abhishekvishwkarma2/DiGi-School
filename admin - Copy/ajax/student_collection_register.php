<?php
// Database connection (replace with your own credentials)
include('../include/config.php');

$request = $_REQUEST;
// ✅ Safe handling of dates
$start_date = $request['start_date'] ?? '';
$end_date   = $request['end_date'] ?? '';
$student_name = $request['student_name'];
$col = array(
    0 => 'id',
);  
$sql = "SELECT ft.*, ms.student_name FROM fee_transactions ft LEFT JOIN master_student_details ms ON ft.student_id = ms.student_id WHERE 1 ";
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
// 🔥 Add this block again (was missing)
if($student_name != ''){
    $sql .= " AND ms.student_name = '$student_name'";
}
$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT ft.*, ms.student_name FROM fee_transactions ft LEFT JOIN master_student_details ms ON ft.student_id = ms.student_id WHERE 1";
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
// 🔥 Add this block again (was missing)
if($student_name != ''){
    $sql .= " AND ms.student_name = '$student_name'";
}
if(!empty($request['search']['value'])){
    $sql.=" AND admission_number = '".$request['search']['value']."' ";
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
            $subdata[]=$row['total_amount'];
            $subdata[]=$row['amount_paid'];
                        $total_amount = floatval($row['total_amount'] ?? 0);
$amount_paid  = floatval($row['amount_paid'] ?? 0);

$subdata[] = $total_amount - $amount_paid;
            // $actions ='<button name="view" data-id="'.$row['class_id'].'" class="btn btn-xs update btn-primary view-btn" data-toggle="modal" data-target="#viewClassModal"><i class="fas fa-eye"></i></button>&nbsp;';
            // $actions .= ' <button name="update" data-id="'.$row['class_id'].'" class="btn btn-xs update btn-warning update-btn" data-toggle="modal" data-target="#updateClassModal"><i class="fas fa-edit"></i></button>&nbsp;';
            // $actions .= ' <button id="delete" class="btn btn-xs btn-danger" data-id="' . $row['class_id'] . '"><i class="fa fa-trash" aria-hidden="true"></i></button>';

            // $subdata[] = $actions;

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



