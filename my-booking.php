<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
  {
header('location:index.php');
}
else{
?><!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">
<title>CarForYou - Responsive Car Dealer HTML5 Template</title>
<!--Bootstrap -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<!--Custome Style -->
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<!--OWL Carousel slider-->
<link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">
<!--slick-slider -->
<link href="assets/css/slick.css" rel="stylesheet">
<!--bootstrap-slider -->
<link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
<!--FontAwesome Font Style -->
<link href="assets/css/font-awesome.min.css" rel="stylesheet">

<!-- SWITCHER -->
		<link rel="stylesheet" id="switcher-css" type="text/css" href="assets/switcher/css/switcher.css" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/red.css" title="red" media="all" data-default-color="true" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/orange.css" title="orange" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/blue.css" title="blue" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/pink.css" title="pink" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/green.css" title="green" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/purple.css" title="purple" media="all" />

<!-- Fav and touch icons -->
<link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/images/favicon-icon/apple-touch-icon-144-precomposed.png">
<link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/images/favicon-icon/apple-touch-icon-114-precomposed.html">
<link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/images/favicon-icon/apple-touch-icon-72-precomposed.png">
<link rel="apple-touch-icon-precomposed" href="assets/images/favicon-icon/apple-touch-icon-57-precomposed.png">
<link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">
<!-- Google-Font-->
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>
<body>

<!-- Start Switcher -->
<?php include('includes/colorswitcher.php');?>
<!-- /Switcher -->

<!--Header-->
<?php include('includes/header.php');?>
<!--Page Header-->
<!-- /Header -->

<!--Page Header-->
<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>My Booking</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="#">Home</a></li>
        <li>My Booking</li>
      </ul>
    </div>
  </div>
  <!-- Dark Overlay-->
  <div class="dark-overlay"></div>
</section>
<!-- /Page Header-->

<?php
$useremail=$_SESSION['login'];
$sql = "SELECT * from tblusers where EmailId=:useremail";
$query = $dbh -> prepare($sql);
$query -> bindParam(':useremail',$useremail, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{ ?>
<section class="user_profile inner_pages">
  <div class="container">
    <div class="user_profile_info gray-bg padding_4x4_40">
      <div class="upload_user_logo"> <img src="assets/images/dealer-logo.jpg" alt="image">
      </div>

      <div class="dealer_info">
        <h5><?php echo htmlentities($result->FullName);?></h5>
        <p><?php echo htmlentities($result->Address);?><br>
          <?php echo htmlentities($result->City);?>&nbsp;<?php echo htmlentities($result->Country); }}?></p>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3 col-sm-3">
       <?php include('includes/sidebar.php');?>
      </div>

      <div class="col-md-9 col-sm-9">
        <div class="profile_wrap">
          <h5 class="uppercase underline">My Bookings </h5>
          <div class="my_vehicles_list">
            <ul class="vehicle_listing">
<?php
$useremail=$_SESSION['login'];
 $sql = "SELECT v.Vimage1 as Vimage1, v.VehiclesTitle, v.id as vid, v.PricePerDay,
               b.BrandName, bk.id as bookingId, bk.FromDate, bk.ToDate, bk.message, bk.Status,
               COALESCE(p.payment_status, 'unpaid') as payment_status,
               p.id as payment_id, p.amount, p.payment_method, p.transaction_id
        FROM tblbooking bk 
        JOIN tblvehicles v ON bk.VehicleId=v.id 
        JOIN tblbrands b ON b.id=v.VehiclesBrand 
        LEFT JOIN tblpayments p ON p.booking_id=bk.id
        WHERE bk.userEmail=:useremail";
$query = $dbh -> prepare($sql);
$query-> bindParam(':useremail', $useremail, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{ 
    // Calculate total amount
    $fromDate = strtotime($result->FromDate);
    $toDate = strtotime($result->ToDate);
    $days = round(($toDate - $fromDate) / (60 * 60 * 24)) + 1; // Add 1 to include both start and end dates
    $totalAmount = $days * $result->PricePerDay;
?>

<li>
                <div class="vehicle_img"> <a href="vehical-details.php?vhid=<?php echo htmlentities($result->vid);?>""><img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" alt="image"></a> </div>
                <div class="vehicle_title">
                  <h6><a href="vehical-details.php?vhid=<?php echo htmlentities($result->vid);?>""> <?php echo htmlentities($result->BrandName);?> , <?php echo htmlentities($result->VehiclesTitle);?></a></h6>
                  <p><b>From Date:</b> <?php echo htmlentities($result->FromDate);?><br /> <b>To Date:</b> <?php echo htmlentities($result->ToDate);?><br /> <b>Total Amount:</b> Rs. <?php echo htmlentities($totalAmount);?></p>
                </div>
                <div class="vehicle_status"> 
                    <?php if($result->Status==1) { ?>
                        <a href="#" class="btn outline btn-xs active-btn">Confirmed</a>
                        
                        <!-- Add Payment Status and Actions -->
                        <div class="payment_status" style="margin-top: 10px;">
                            <?php if($result->payment_status == 'unpaid') { ?>
                                <form method="post" action="process-payment.php">
                                    <input type="hidden" name="booking_id" value="<?php echo $result->bookingId; ?>">
                                    <input type="hidden" name="amount" value="<?php echo $totalAmount; ?>">
                                    <div class="form-group" style="margin-bottom: 10px;">
                                        <select name="payment_method" class="form-control" id="payment_method" onchange="togglePaymentFields()" required>
                                            <option value="">Select Payment Method</option>
                                            <option value="Credit Card">Credit Card</option>
                                            <option value="Debit Card">Debit Card</option>
                                            <option value="Bank Transfer">Bank Transfer</option>
                                            <option value="UPI">UPI Payment</option>
                                        </select>
                                    </div>
                                    <div id="transaction_fields" style="display: none;">
                                        <div class="form-group">
                                            <input type="text" name="transaction_id" class="form-control" placeholder="Enter Transaction/Reference ID" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-block">Submit Payment</button>
                                    </div>
                                </form>
                            <?php } else { ?>
                                <p><b>Payment Status:</b> <?php echo ucfirst($result->payment_status); ?></p>
                                <?php if($result->payment_status == 'confirmed') { ?>
                                    <p><b>Payment Method:</b> <?php echo $result->payment_method; ?></p>
                                    <p><b>Transaction ID:</b> <?php echo $result->transaction_id; ?></p>
                                    <a href="generate-receipt.php?booking_id=<?php echo $result->bookingId; ?>" 
                                       class="btn btn-xs btn-success" target="_blank">Download Receipt</a>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    <?php } else if($result->Status==2) { ?>
                        <a href="#" class="btn outline btn-xs">Cancelled</a>
                    <?php } else { ?>
                        <a href="#" class="btn outline btn-xs">Not Confirm yet</a>
                    <?php } ?>
                    <div class="clearfix"></div>
                </div>
       <div style="float: left"><p><b>Message:</b> <?php echo htmlentities($result->message);?> </p></div>
              </li>
              <?php }} ?>


            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- UPI Payment Instructions Modal -->
<div class="modal fade" id="upiModal" tabindex="-1" role="dialog" aria-labelledby="upiModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="upiModalLabel">UPI Payment Instructions</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <h5>Amount to Pay: Rs. <?php echo htmlentities($totalAmount); ?></h5>
                    <div class="mt-3">
                        <h5>UPI ID:</h5>
                        <div class="h3">carrental@upi</div>
                    </div>
                </div>
                <ol>
                    <li>Open your UPI app (Google Pay/PhonePe/BHIM/Paytm)</li>
                    <li>Select 'Pay by UPI ID/VPA'</li>
                    <li>Enter our UPI ID: carrental@upi</li>
                    <li>Enter amount: Rs. <?php echo htmlentities($totalAmount); ?></li>
                    <li>Complete the payment</li>
                    <li>Enter the UPI Transaction ID below to confirm your payment</li>
                </ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function togglePaymentFields() {
    var paymentMethod = document.getElementById('payment_method').value;
    var transactionFields = document.getElementById('transaction_fields');
    
    // Show/hide transaction fields based on payment method selection
    transactionFields.style.display = paymentMethod ? 'block' : 'none';
    
    // Show UPI modal if UPI is selected
    if (paymentMethod === 'UPI') {
        $('#upiModal').modal('show');
    }
}

// Initialize form state on page load
document.addEventListener('DOMContentLoaded', function() {
    togglePaymentFields();
});
</script>

<!--/my-vehicles-->
<?php include('includes/footer.php');?>

<!-- Scripts -->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/interface.js"></script>
<!--Switcher-->
<script src="assets/switcher/js/switcher.js"></script>
<!--bootstrap-slider-JS-->
<script src="assets/js/bootstrap-slider.min.js"></script>
<!--Slider-JS-->
<script src="assets/js/slick.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
</body>
</html>
<?php } ?>
