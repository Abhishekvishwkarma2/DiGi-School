<?php
// Database connection (replace with your own credentials)
include('../include/config.php');
session_start();

$request = $_REQUEST;
// ✅ Safe handling of dates
$class_id = $request['class_id'] ?? '';
$section   = $request['section'] ?? '';
$col = array(
    0 => 'student_id',
);  
$username=$_SESSION['username']; 

$sql = "SELECT * FROM `master_student_details` WHERE `class`='$class_id' AND `section`='$section'";

$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql = "SELECT * FROM `master_student_details` WHERE `class`='$class_id' AND `section`='$section'";

if(!empty($request['search']['value'])){
    $sql.=" AND student_name LIKE '%".$request['search']['value']."%' ";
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
            $subdata[]="$i";
            $subdata[]=$row['roll_no'];
            $subdata[]=$row['student_name'];
            $actions ='<input type="text" name="attendance" id="attendance" value="P">';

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



