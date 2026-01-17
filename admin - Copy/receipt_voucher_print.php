<?php
    include_once('include/config.php');

   $msg = "";
   // === Generate Voucher Number ===
if (!isset($_GET['id'])) {
    die("Invalid request");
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
                                <h4 class="text-center mt-3">Receipt Voucher Print</h4>
                            </div>
                            <div class="card-body">
                                <?php echo $msg; ?>
                                <?php 
                                $id = intval($_GET['id']);

$sql = "SELECT * FROM receipt_voucher WHERE receipt_voucher_id='$id'";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);
                                ?>
                              <div class="voucher-box">
    <h2>Receipt Voucher</h2>
    <table>
        <tr>
        <td><b>Account Heaad:</b> <?= $row['account_head']; ?></td>    
        <td><b>Voucher No:</b> <?= $row['voucher_no']; ?></td>
            
        </tr>
        <tr>
            <td><b>Date:</b> <?= $row['voucher_date']; ?></td>
            <td><b>Session:</b> <?= $row['session_year']; ?></td>
        </tr>
    </table>

    <h3>Payer Details</h3>
    <table>
        <tr><td><b>Name:</b></td><td><?= $row['payer_name']; ?></td></tr>
        <tr><td><b>Contact:</b></td><td><?= $row['payer_contact']; ?></td></tr>
        <tr><td><b>Purpose:</b></td><td><?= $row['payment_reason']; ?></td></tr>
    </table>

    <?php if ($row['receipt_mode'] != "Cash") { ?>
    <h3>Bank / Transaction Details</h3>
    <table>
        <tr><td><b>Bank:</b></td><td><?= $row['bank_name']; ?></td></tr>
        <tr><td><b>Branch:</b></td><td><?= $row['branch_name']; ?></td></tr>
        <tr><td><b>IFSC:</b></td><td><?= $row['account_ifsc']; ?></td></tr>
        <tr><td><b>Transaction ID:</b></td><td><?= $row['transaction_id']; ?></td></tr>
        <tr><td><b>Txn Date:</b></td><td><?= $row['transaction_date']; ?></td></tr>
    </table>
    <?php } ?>

    <h3>Receipt Details</h3>
    <table>
        <tr>
            <td><b>Total Amount</b></td>
            <td class="amount"><?= number_format($row['amounts'], 2); ?></td>
        </tr>
        <!-- <tr>
            <td><b>Advance/Adjustment</b></td>
            <td class="amount"><?= number_format($row['advance_adjustment'], 2); ?></td>
        </tr>
        <tr>
            <td><b>Net Amount</b></td>
            <td class="amount"><b><?= number_format($row['net_amount'], 2); ?></b></td>
        </tr> -->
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
    printWindow.document.write('<html><head><title>Receipt Voucher</title>');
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