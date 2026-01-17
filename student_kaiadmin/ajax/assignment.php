<?php
// Database connection (replace with your own credentials)
include('../include/config.php');
session_start();

$request = $_REQUEST;
// ✅ Safe handling of dates

$col = array(
    0 => 'created_at',
);  
$admission_no=$_SESSION['admission_no']; 
$query_student=mysqli_query($conn,"SELECT `class`,`section` FROM `master_student_details` WHERE `admission_no`='$admission_no'");
$row_student=mysqli_fetch_assoc($query_student);
$class=$row_student['class'];
$section=$row_student['section'];
$sql = "SELECT * FROM `master_assignment` WHERE `class`='$class' AND `section`='$section'";

$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql = "SELECT * FROM `master_assignment` WHERE `class`='$class' AND `section`='$section'";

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
   //$actions = ''; // ✅ Initialize here
            $dateOnly = date('d-m-Y', strtotime($row['created_at']));
            if($row['attachement'] != ''){
                $downloadbtn = '<a href="../admin/resources/' . $row['attachement'] . '" class="btn btn-xs update btn-primary"><i class="fas fa-download"></i></a>';        
            }else{
                $downloadbtn = '';    
            }
            $subdata[]="$i";
            $subdata[]=$dateOnly;
            $subdata[]=$row['class'].'-'.$row['section'];
            $subdata[]=$row['title'];
            $subdata[]=$downloadbtn;
          

            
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



