<?php
// Database connection (replace with your own credentials)
include('../include/config.php');
session_start();

$request = $_REQUEST;
// ✅ Safe handling of dates
$start_date = $request['start_date'] ?? '';
$end_date   = $request['end_date'] ?? '';
$col = array(
    0 => 'assignment_id',
);  
$username=$_SESSION['username']; 

$sql = "SELECT * FROM `master_assignment` WHERE 1 AND created_by='$username'";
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

$sql = "SELECT * FROM `master_assignment` WHERE 1 AND created_by='$username'";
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
            if($row['attachement'] != ''){
                $downloadbtn = '<a href="resources/' . $row['attachement'] . '" class="btn btn-xs update btn-primary"><i class="fas fa-download"></i></a>';        
            }else{
                $downloadbtn = '';    
            }
            $subdata[]="$i";
            $subdata[]=$dateOnly;
            $subdata[]=$row['class'].'-'.$row['section'];
            $subdata[]=$row['title'];
            $subdata[]=$downloadbtn;
            $actions ='<a href="view_assignment.php?assignment_id=' . $row['assignment_id'] . '" name="update" id="' . $row['assignment_id'] . '" class="btn btn-xs update btn-primary"><i class="fas fa-eye"></i></a>&nbsp;';
            $actions .= '<a href="update_assignment.php?assignment_id=' . $row['assignment_id'] . '" name="update" id="' . $row['assignment_id'] . '" class="btn btn-xs update btn-warning"><i class="fas fa-edit"></i></a>&nbsp;';
            $actions .= '<button id="delete" class="btn btn-xs btn-danger" data-id="' . $row['assignment_id'] . '"><i class="fa fa-trash" aria-hidden="true"></i></button>';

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



