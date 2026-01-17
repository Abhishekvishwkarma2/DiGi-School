<?php
// Database connection (replace with your own credentials)
include('../include/config.php');


//$id=$_SESSION['id'];
$request=$_REQUEST;
$col =array(
    0  =>  'cc.admission_no',
);  //create column like table in database
$sql = "SELECT cc.*, s.admission_no, s.student_name,s.class,s.section,s.roll_no 
FROM cc cc
JOIN master_student_details s 
    ON TRIM(s.admission_no) = TRIM(cc.admission_no)
WHERE 1";

$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT cc.*, s.admission_no, s.student_name,s.class,s.section,s.roll_no 
FROM cc cc
JOIN master_student_details s 
    ON TRIM(s.admission_no) = TRIM(cc.admission_no)
WHERE 1";

if(!empty($request['search']['value'])){
    $sql.=" AND s.student_name LIKE '%".$request['search']['value']."%' ";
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
            $subdata[]=$row['admission_no'];
            $subdata[]=$row['student_name'];
            $subdata[]=$row['class'].'-'.$row['section'];
            $subdata[]=$row['roll_no'];
            $subdata[]=$row['remarks'];
            $subdata[]=$row['applied_on'];
            /// --- Action buttons ---
    if($row['status']=="pending"){
        $actions = '<a href="cc_request.php?approve='.$row['cc_request_id'].'" class="btn btn-sm btn-success">Approve</a> 
                    <a href="cc_request.php?reject='.$row['cc_request_id'].'" class="btn btn-sm btn-danger">Reject</a>';
    } elseif($row['status']=="approved"){
        $actions = ' <a href="character_report.php?id='.$row['cc_request_id'].'" class="btn btn-sm btn-primary">Download Character certificate</a>';
    } else {
        $actions = '<span class="text-white badge bg-danger">Rejected</span>';
    }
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



