<?php
include_once('include/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div id="wrapper">
    <?php include_once('include/sidebar.php'); ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include_once('include/topbar.php'); ?>

            <div class="container-fluid">
                <div class="card shadow mb-4 mt-2">
                    <div class="card-header py-3">
                        <h4 class="mt-2 text-center">View Attendance</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" autocomplete="off">
                            <div class="form-group form-inline row ml-2">
<input type="date" class="col-md-3 form-control" name="attendance_from_date" id="attendance_from_date">
<input type="date" class="col-md-3 form-control" name="attendance_to_date" id="attendance_to_date">
                                <button name="filter" class="col-md-3 btn btn-info btn-user" id="filter">Get Data</button>
                            </div>
                        </form>

                        <table class="table table-bordered display nowrap" id="salaryTable">
                            <thead>
                                <tr>
                                    <th>SL No</th>
                                    <th>Roll No</th>
                                    <th>Name</th>
                                    <th>Attendance</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>

                       
                    </div>
                </div>
            </div>
        </div>
        <?php include_once('include/footer.php');?>
    </div>
</div>

<?php include_once('include/scrolltotop.php');?>
<?php include_once('include/script.php');?>

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    $('#saveAll').hide();

    function datatable(){
         var attendance_from_date = $('#attendance_from_date').val(); // ✅ use .val()
          var attendance_to_date = $('#attendance_to_date').val(); // ✅ use .val()
        $('#salaryTable').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                url :"ajax/attendance.php",
                type: "POST",
                data: {
                    attendance_from_date: attendance_from_date,
                    attendance_to_date: attendance_to_date
                }
            },
            "order": [[ 0, "asc" ]],
            "columnDefs":[
                {"targets":[0,1,2,3],"orderable":false},
            ],
            "pageLength": 20000,
            "destroy": true
        });
    }

    $('#filter').click(function(e){
        e.preventDefault();
        datatable();
        $('#saveAll').show();
    });

    // Save All Attendance
    $(document).on('click', '#saveAll', function () {
        var allData = [];

        $('#salaryTable tbody tr').each(function(){
            var row = $(this);
            var roll_no = row.find('td:eq(1)').text().trim();
            var name = row.find('td:eq(2)').text().trim();
            var attendance = row.find('td:eq(3) input').val(); // dropdown value

            allData.push({
                roll_no: roll_no,
                name: name,
                attendance: attendance
            });
        });

        if(allData.length === 0){
            alert("No data to save!");
            return;
        }
        console.log(allData);
        $.ajax({
            url: "ajax/save_attendance.php",
            type: "POST",
            data: {
                attendanceData: allData,
                class_id: $('#class').val(),
                section: $('#section').val()
            },
            dataType: "json",
            success: function(response) {
                if(response.status === "success"){
                    alert("Attendance saved successfully!");
                     location.reload();    // reload full page
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function(xhr, status, error){
                alert("AJAX Error: " + error);
            }
        });
    });
});
</script>
</body>
</html>
