<?php
// Database connection (replace with your own credentials)
include('../include/config.php');


//$id=$_SESSION['id'];
$request=$_REQUEST;
$col =array(
    0  =>  'printer_id',
);  //create column like table in database
$sql = "SELECT * FROM `master_printer` WHERE 1";

$query=mysqli_query($conn,$sql);

$totalData=mysqli_num_rows($query);

$totalFilter=$totalData;
//Search

$sql ="SELECT * FROM `master_printer` WHERE 1";

if(!empty($request['search']['value'])){
    $sql.=" AND paper_size = '".$request['search']['value']."' ";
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
            $subdata[]=$row['paper_size'];
            $subdata[]=$row['page'];
              // Status button
    if ($row['status'] == 'Active') {
        $statusBtn = '<button class="btn btn-success btn-sm changeStatus" 
                        data-id="'.$row['printer_id'].'" 
                        data-status="Active">Active</button>';
    } else {
        $statusBtn = '<button class="btn btn-danger btn-sm changeStatus" 
                        data-id="'.$row['printer_id'].'" 
                        data-status="Inactive">Inactive</button>';
    }

    $subdata[] = $statusBtn;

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



