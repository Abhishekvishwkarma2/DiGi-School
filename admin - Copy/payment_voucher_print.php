<?php
    include_once('include/config.php');

   $msg = "";
if (!isset($_GET['id'])) {
    die("Invalid Request");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include_once('include/header.php'); ?>
     <style>
        .voucher-box { border: 2px solid #000; padding: 20px; width: 700px; margin: auto; }
        h2 { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td, th { padding: 8px; border: 1px solid #000; }
        .amount { text-align: right; }
        .footer { margin-top: 30px; }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
            <?php include_once('include/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                    <?php include_once('include/topbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="card shadow mb-4 mt-2" style="width:100% !important">
                            <div class="card-header py-3">
                                <h4 class="text-center mt-3">Payment Voucher Print</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <?php
                                $id = intval($_GET['id']);

// fetch voucher
$sql = "SELECT * FROM payment_voucher WHERE voucher_id='$id'";
$res = mysqli_query($conn, $sql);
if (!$res || mysqli_num_rows($res) == 0) {
    die("Voucher not found");
}
$row = mysqli_fetch_assoc($res);
?>
                              <div class="voucher-box">
    <h2>Payment Voucher</h2>
   <table>
        <tr>
            <td><b>Account Head:</b> <?php echo $row['account_head']; ?></td>
            <td><b>Voucher No:</b> <?php echo $row['voucher_no']; ?></td>
        </tr>
         <tr>
            <td><b>Date:</b> <?php echo date("d-m-Y", strtotime($row['voucher_date'])); ?></td>
            <td><b>Session:</b> <?php echo $row['session_year']; ?></td>
        </tr>
        <tr>
            <td colspan="3"><b>Payee:</b> <?php echo $row['payee_name']; ?> (<?php echo $row['payee_contact']; ?>)</td>
        </tr>
        <tr>
            <td colspan="3"><b>Reason:</b> <?php echo $row['payment_reason']; ?></td>
        </tr>
    </table>

    <h4>Payment Details</h4>
    <table border="1">
        <tr>
            <td><b>Particulars</b></td>
            <td><b>Amount</b></td>
        </tr>
        <tr>
            <td><?php echo $row['particulars']; ?></td>
            <td class="text-right"><?php echo number_format($row['amounts'],2); ?></td>
        </tr>
        <tr>
            <td class="text-right"><b>Total</b></td>
            <td class="text-right"><?php echo number_format($row['total_amount'],2); ?></td>
        </tr>
        <tr>
            <td class="text-right"><b>Advance Adjustment</b></td>
            <td class="text-right"><?php echo number_format($row['advance_adjustment'],2); ?></td>
        </tr>
        <tr>
            <td class="text-right"><b>Net Paid</b></td>
            <td class="text-right"><b><?php echo number_format($row['net_amount'],2); ?></b></td>
        </tr>
    </table>

    <br><br>
    <table>
        <tr>
            <td class="signature">Prepared By<br><?php echo $row['prepared_by']; ?></td>
            <td class="signature">Approved By<br><?php echo $row['approved_by']; ?></td>
            <td class="signature">Received By<br><?php echo $row['received_by']; ?></td>
        </tr>
    </table>

    <div class="footer">
        <p><b>Prepared By:</b> <?= $row['prepared_by']; ?></p>
        <p><b>Remarks:</b> <?= $row['remarks']; ?></p>
        <p style="text-align:right;"><i>Authorized Signatory</i></p>
    </div>
</div>
<br>
<center><button onclick="printVoucher()">Print Receipt</button></center>
                                </form>
                             </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
                <?php include_once('include/footer.php');?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <?php include_once('include/scrolltotop.php');?>

    <?php include_once('include/script.php');?>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
function printVoucher() {
    var printContents = document.querySelector('.voucher-box').outerHTML;

    var printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Payment Voucher</title>');
    printWindow.document.write('<style>');
    
    /* === A5 Paper Print Setup === */
    printWindow.document.write('@page { size: A5 portrait; margin: 10mm; }');
    printWindow.document.write('body{ font-family: Arial, sans-serif; margin:0; padding:0;}');
    printWindow.document.write('.voucher-box { border:2px solid #000; padding:15px; width:100%; box-sizing:border-box;}');
    printWindow.document.write('h2 { text-align:center; margin-bottom:10px;}');
    printWindow.document.write('table { width:100%; border-collapse: collapse; margin-top:10px;}');
    printWindow.document.write('td,th { padding:6px; border:1px solid #000; font-size:12px;}');
    printWindow.document.write('.amount { text-align:right;}');
    printWindow.document.write('.footer { margin-top:20px; font-size:12px;}');
    
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(printContents);
    printWindow.document.write('</body></html>');
    printWindow.document.close();

    // Trigger print
    printWindow.print();
}
               
    </script>

</body>

</html>