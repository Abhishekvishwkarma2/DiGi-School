<?php
// Database connection (replace with your own credentials)
include('../include/config.php');

//$id=$_SESSION['id'];
$request=$_REQUEST;
$col =array(
    0  =>  'student_id',
);  //create column like table in database
$sql = "SELECT msd.*, mc.class AS class_name, ms.section AS section_name FROM master_student_details msd LEFT JOIN master_class mc ON msd.class = mc.class_id LEFT JOIN master_section ms ON msd.section = ms.section_id WHERE 1 ";

$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT msd.*, mc.class AS class_name, ms.section AS section_name FROM master_student_details msd LEFT JOIN master_class mc ON msd.class = mc.class_id LEFT JOIN master_section ms ON msd.section = ms.section_id WHERE 1 ";

if(!empty($request['search']['value'])){
    $sql.=" AND student_name LIKE '%".$request['search']['value']."%' ";
    $sql.=" OR admission_no LIKE '%".$request['search']['value']."%' ";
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
            $subdata[]='<a href="../student/index.php?admission_no='.$row['admission_no'].'" target="_blank" name="admission_no" id="'.$row['admission_no'].'">'.$row['admission_no'].'</a>';
            $subdata[]=$row['student_name'];
            $subdata[]=$row['class'];
            $subdata[]=$row['roll_no'];
            $actions ='<a href="view_student.php?student_id='.base64_encode($row['student_id']).'" name="view" id="'.$row['student_id'].'" class="btn btn-xs update btn-primary"><i class="fas fa-eye"></i></a>&nbsp;';
            $actions .= ' <a href="update_student.php?student_id=' .base64_encode($row['student_id']) . '" name="update" id="' . $row['student_id'] . '" class="btn btn-xs update btn-warning"><i class="fas fa-edit"></i></a>&nbsp;';
            $actions .= ' <button id="delete" class="btn btn-xs btn-danger" data-id="' . $row['student_id'] . '"><i class="fa fa-trash" aria-hidden="true"></i></button>';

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



