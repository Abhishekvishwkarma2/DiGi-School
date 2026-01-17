<?php
// Database connection (replace with your own credentials)
include('../include/config.php');


$request = $_REQUEST;
// ✅ Safe handling of dates
$class_id = $request['class_id'] ?? '';
$fee_category   = $request['fee_category'] ?? '';
$col = array(
    0 => 'class_id',
);  


$sql = "SELECT fpc.*,fh.fee_head FROM fee_plan_config fpc INNER JOIN master_fee_head_group fh ON fh.fee_head_group_id=fpc.fee_head_id WHERE 1 ";
if ($class_id) {
    $sql .= " AND `class_id` = '$class_id'";
}
if ($fee_category) {
    $sql .= " AND `category_id` = '$fee_category'";
}
$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql = "SELECT fpc.*,fh.fee_head FROM fee_plan_config fpc INNER JOIN master_fee_head_group fh ON fh.fee_head_group_id=fpc.fee_head_id WHERE 1 ";
if ($class_id) {
    $sql .= " AND `class_id` = '$class_id'";
}
if ($fee_category) {
    $sql .= " AND `category_id` = '$fee_category'";
}
if(!empty($request['search']['value'])){
    $sql.=" AND fee_head LIKE '%".$request['search']['value']."%' ";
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
        $actions ='';
            $subdata[]="$i";
            $subdata[]=$row['class_id'];
            $subdata[]=$row['fee_head'];
            $subdata[]=$row['fee_value'];
            $subdata[]=$row['category_id'];
            $actions ='<button name="view" data-id="'.$row['id'].'" class="btn btn-xs update btn-primary view-btn" data-toggle="modal" data-target="#viewClassModal"><i class="fas fa-eye"></i></button>&nbsp;';
            $actions .= ' <button name="update" data-id="'.$row['id'].'" class="btn btn-xs update btn-warning update-btn" data-toggle="modal" data-target="#updateClassModal"><i class="fas fa-edit"></i></button>&nbsp;';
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



