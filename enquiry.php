<?php
    include_once('config.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Configure Fees Plan</title>
    <style>
        label { font-weight: bold; display: block; margin-top: 10px; }
        .box { border: 1px solid #ccc; padding: 10px; margin-top: 10px; }
    </style>
</head>
<body>
    <h2>Enquiry Form</h2>

         <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" autocomplete="off">
                                    <div class="bg-primary mb-4" style="padding:15px;"><h6 class="text-white">Basic Details</h6></div>
                                    <div class="form-group">
                                        <label>Name</label><span class="text text-danger">*</span>
                                        <input type="text" class="form-control" name="name" id="name">    
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label><span class="text text-danger">*</span>
                                        <input type="email" class="form-control" name="email" id="email">    
                                    </div>
                                     <div class="form-group">
                                        <label>Subject</label><span class="text text-danger">*</span>
                                        <input type="text" class="form-control" name="subject" id="subject">    
                                    </div>
                                    <div class="form-group">
                                        <label>Message</label><span class="text text-danger">*</span>
                                        <textarea class="form-control" name="message" id="message" placeholder="Enter Full Address"></textarea>    
                                    </div>
                                    <button name="register" class="btn btn-info btn-user btn-block">Submit</button>
                                </form>
</body>
</html>
