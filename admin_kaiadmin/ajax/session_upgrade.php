<?php
// Database connection (replace with your own credentials)
include('../include/config.php');

$class_id=$_POST['class_id'];
$request=$_REQUEST;
$col =array(
    0  =>  'student_id',
    1  =>  'student_name'
);  //create column like table in database

$sql = "SELECT * FROM `master_student_details` WHERE 1 AND class='$class_id'";

$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT * FROM `master_student_details` WHERE 1 AND class='$class_id'";

if(!empty($request['search']['value'])){
    $sql.=" AND emp_id = '".$request['search']['value']."' ";
    //$sql.=" OR emp_name Like '%".$request['search']['value']."%' ";
    // $sql.=" OR lastname Like '%".$request['search']['value']."%' ";
    // $sql.=" OR email Like '%".$request['search']['value']."%' ";
    // $sql.=" OR mobile_number Like '%".$request['search']['value']."%' ";
    // $sql.=" OR gender Like '%".$request['search']['value']."%' ";
    // $sql.=" OR dob Like '%".$request['search']['value']."%' ";
    // $sql.=" OR passing_year Like '%".$request['search']['value']."%' ";
    // $sql.=" OR status Like '%".$request['search']['value']."%' ";
    // $sql.=" OR passing_year Like '%".$request['search']['value']."%' ";
    // $sql.=" OR created_at Like '%".$request['search']['value']."%' ";
}
// $query=mysqli_query($conn,$sql);
// $totalData=mysqli_num_rows($query);
//Order
$sql.=" ORDER BY ".$col[$request['order'][0]['column']]."   ".$request['order'][0]['dir']."  LIMIT ".
    $request['start']."  ,".$request['length']."  ";
$query=mysqli_query($conn,$sql);
$data=array();
 $i=1;

    while($row=mysqli_fetch_assoc($query)){
        $subdata=array();
       
            $subdata[]='<input type="checkbox" class="student_checkbox" value="'.$row['admission_no'].'">';
            $subdata[]=$row['admission_no'];
            $subdata[]=$row['student_name'];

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



