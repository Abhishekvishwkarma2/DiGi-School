<?php
// Database connection (replace with your own credentials)
include('../include/config.php');


$request = $_REQUEST;
// ✅ Safe handling of dates
$start_date = $request['start_date'] ?? '';
$end_date   = $request['end_date'] ?? '';
$col = array(
    0 => 'notice_id',
);  


$sql = "SELECT * FROM `master_notice` WHERE 1";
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

$sql = "SELECT * FROM `master_notice` WHERE 1";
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
    $sql.=" AND title LIKE '%".$request['search']['value']."%' ";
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
   $actions = ''; // ✅ Initialize here
            $dateOnly = date('d-m-Y', strtotime($row['created_at']));
            $subdata[]="$i";
            $subdata[]=$dateOnly;
            $subdata[]=$row['title'];
            // $actions ='<button name="view" data-id="'.$row['class_id'].'" class="btn btn-xs update btn-primary view-btn" data-toggle="modal" data-target="#viewClassModal"><i class="fas fa-eye"></i></button>&nbsp;';
            $actions .= '<a href="update_notice.php?notice_id=' . $row['notice_id'] . '" name="update" id="' . $row['notice_id'] . '" class="btn btn-xs update btn-warning"><i class="fas fa-edit"></i></a>&nbsp;';
            $actions .= '<button id="delete" class="btn btn-xs btn-danger" data-id="' . $row['notice_id'] . '"><i class="fa fa-trash" aria-hidden="true"></i></button>';

            $subdata[] = $actions;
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



