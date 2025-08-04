<?php 
session_start();
include('includes/config.php');
error_reporting(0);

// Function to check if vehicle is available for the given dates
function isVehicleAvailable($dbh, $vehicleId, $fromDate, $toDate) {
    $sql = "SELECT COUNT(*) as bookingCount 
            FROM tblbooking 
            WHERE VehicleId = :vehicleId 
            AND Status = 1 
            AND (
                (FromDate BETWEEN :fromDate AND :toDate)
                OR (ToDate BETWEEN :fromDate AND :toDate)
                OR (:fromDate BETWEEN FromDate AND ToDate)
            )";
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':vehicleId', $vehicleId, PDO::PARAM_INT);
    $query->bindParam(':fromDate', $fromDate, PDO::PARAM_STR);
    $query->bindParam(':toDate', $toDate, PDO::PARAM_STR);
    $query->execute();
    
    $result = $query->fetch(PDO::FETCH_OBJ);
    return $result->bookingCount == 0;
}

if(isset($_POST['submit']))
{
$fromdate=$_POST['fromdate'];
$todate=$_POST['todate']; 
$message=$_POST['message'];
$useremail=$_SESSION['login'];
$status=0;
$vhid=$_GET['vhid'];

// Check if the dates are valid
if(strtotime($fromdate) >= strtotime($todate)) {
    echo "<script>alert('End date must be after start date');</script>";
} 
// Check if the vehicle is available for these dates
else if(!isVehicleAvailable($dbh, $vhid, $fromdate, $todate)) {
    echo "<script>alert('Vehicle is not available for the selected dates. Please choose different dates.');</script>";
}
else {
    $sql="INSERT INTO  tblbooking(userEmail,VehicleId,FromDate,ToDate,message,Status) VALUES(:useremail,:vhid,:fromdate,:todate,:message,:status)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':useremail',$useremail,PDO::PARAM_STR);
    $query->bindParam(':vhid',$vhid,PDO::PARAM_STR);
    $query->bindParam(':fromdate',$fromdate,PDO::PARAM_STR);
    $query->bindParam(':todate',$todate,PDO::PARAM_STR);
    $query->bindParam(':message',$message,PDO::PARAM_STR);
    $query->bindParam(':status',$status,PDO::PARAM_STR);
    $query->execute();
    $lastInsertId = $dbh->lastInsertId();
    if($lastInsertId)
    {
        echo "<script>alert('Booking successful.');</script>";
    }
    else 
    {
        echo "<script>alert('Something went wrong. Please try again');</script>";
    }
}
}

?>


<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">
<title>Car Rental Port | Vehicle Details</title>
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
<link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/images/favicon-icon/apple-touch-icon-144-precomposed.png">
<link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/images/favicon-icon/apple-touch-icon-114-precomposed.html">
<link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/images/favicon-icon/apple-touch-icon-72-precomposed.png">
<link rel="apple-touch-icon-precomposed" href="assets/images/favicon-icon/apple-touch-icon-57-precomposed.png">
<link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
.date-picker-wrapper {
    position: relative;
    margin-bottom: 15px;
}

.date-picker-wrapper .form-control {
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 10px 15px;
    width: 100%;
    color: #495057;
    font-size: 14px;
    height: 45px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

/* Flatpickr calendar customization */
.flatpickr-calendar {
    background: #fff;
    border: 1px solid #ddd;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.flatpickr-day {
    border-radius: 4px;
    font-size: 14px;
    color: #333;
    font-weight: 500;
}

.flatpickr-day.selected {
    background: #007bff;
    border-color: #007bff;
}

.flatpickr-day:hover {
    background: #f0f0f0;
}

.flatpickr-day.disabled {
    background-color: #ffebee !important;
    color: #dc3545 !important;
    text-decoration: line-through;
    opacity: 0.7;
}

.flatpickr-current-month {
    font-size: 16px;
    color: #333;
}

.flatpickr-weekday {
    color: #666;
    font-weight: 600;
}

.date-status {
    margin-top: 8px;
    padding: 8px 12px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 500;
    display: none;
}

.date-status.available {
    background-color: #e8f5e9;
    color: #2e7d32;
    display: block;
    border: 1px solid #c8e6c9;
}

.date-status.unavailable {
    background-color: #ffebee;
    color: #c62828;
    display: block;
    border: 1px solid #ffcdd2;
}

.date-legend {
    margin-top: 15px;
    padding: 12px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 4px;
}

.legend-item {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
    font-size: 13px;
}

.legend-color {
    width: 20px;
    height: 20px;
    margin-right: 10px;
    border-radius: 3px;
}

.legend-available {
    background-color: #fff;
    border: 1px solid #ddd;
}

.legend-unavailable {
    background-color: #ffebee;
    border: 1px solid #ffcdd2;
}

/* Form group styling */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: 500;
    font-size: 14px;
}

/* Sidebar widget specific styles */
.sidebar_widget {
    background: #fff;
    padding: 20px;
    border: 1px solid #e5e5e5;
    border-radius: 4px;
    margin-bottom: 30px;
}

.widget_heading {
    margin-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 10px;
}

.widget_heading h5 {
    margin: 0;
    color: #333;
    font-size: 16px;
    font-weight: 600;
}

.widget_heading h5 i {
    margin-right: 8px;
    color: #007bff;
}
</style>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
<body>

<!-- Start Switcher -->
<?php include('includes/colorswitcher.php');?>
<!-- /Switcher -->  

<!--Header-->
<?php include('includes/header.php');?>
<!-- /Header --> 

<!--Listing-Image-Slider-->

<?php 
$vhid=intval($_GET['vhid']);
$sql = "SELECT tblvehicles.*,tblbrands.BrandName,tblbrands.id as bid  from tblvehicles join tblbrands on tblbrands.id=tblvehicles.VehiclesBrand where tblvehicles.id=:vhid";
$query = $dbh -> prepare($sql);
$query->bindParam(':vhid',$vhid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{  
$_SESSION['brndid']=$result->bid;  
?>  

<section id="listing_img_slider">
  <div><img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" class="img-responsive" alt="image" width="900" height="560"></div>
  <div><img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage2);?>" class="img-responsive" alt="image" width="900" height="560"></div>
  <div><img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage3);?>" class="img-responsive" alt="image" width="900" height="560"></div>
  <div><img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage4);?>" class="img-responsive"  alt="image" width="900" height="560"></div>
  <?php if($result->Vimage5=="")
{

} else {
  ?>
  <div><img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage5);?>" class="img-responsive" alt="image" width="900" height="560"></div>
  <?php } ?>
</section>
<!--/Listing-Image-Slider-->


<!--Listing-detail-->
<section class="listing-detail">
  <div class="container">
    <div class="listing_detail_head row">
      <div class="col-md-9">
        <h2><?php echo htmlentities($result->BrandName);?> , <?php echo htmlentities($result->VehiclesTitle);?></h2>
      </div>
      <div class="col-md-3">
        <div class="price_info">
          <p>Rs.<?php echo htmlentities($result->PricePerDay);?> </p>Per Day
         
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-9">
        <div class="main_features">
          <ul>
          
            <li> <i class="fa fa-calendar" aria-hidden="true"></i>
              <h5><?php echo htmlentities($result->ModelYear);?></h5>
              <p>Reg.Year</p>
            </li>
            <li> <i class="fa fa-cogs" aria-hidden="true"></i>
              <h5><?php echo htmlentities($result->FuelType);?></h5>
              <p>Fuel Type</p>
            </li>
       
            <li> <i class="fa fa-user-plus" aria-hidden="true"></i>
              <h5><?php echo htmlentities($result->SeatingCapacity);?></h5>
              <p>Seats</p>
            </li>
          </ul>
        </div>
        <div class="listing_more_info">
          <div class="listing_detail_wrap"> 
            <!-- Nav tabs -->
            <ul class="nav nav-tabs gray-bg" role="tablist">
              <li role="presentation" class="active"><a href="#vehicle-overview " aria-controls="vehicle-overview" role="tab" data-toggle="tab">Vehicle Overview </a></li>
          
              <li role="presentation"><a href="#accessories" aria-controls="accessories" role="tab" data-toggle="tab">Accessories</a></li>
            </ul>
            
            <!-- Tab panes -->
            <div class="tab-content"> 
              <!-- vehicle-overview -->
              <div role="tabpanel" class="tab-pane active" id="vehicle-overview">
                
                <p><?php echo htmlentities($result->VehiclesOverview);?></p>
              </div>
              
              
              <!-- Accessories -->
              <div role="tabpanel" class="tab-pane" id="accessories"> 
                <!--Accessories-->
                <table>
                  <thead>
                    <tr>
                      <th colspan="2">Accessories</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Air Conditioner</td>
<?php if($result->AirConditioner==1)
{
?>
                      <td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else { ?> 
   <td><i class="fa fa-close" aria-hidden="true"></i></td>
   <?php } ?> </tr>

<tr>
<td>AntiLock Braking System</td>
<?php if($result->AntiLockBrakingSystem==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else {?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
                    </tr>

<tr>
<td>Power Steering</td>
<?php if($result->PowerSteering==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else { ?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
</tr>
                   

<tr>

<td>Power Windows</td>

<?php if($result->PowerWindows==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else { ?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
</tr>
                   
 <tr>
<td>CD Player</td>
<?php if($result->CDPlayer==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else { ?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
</tr>

<tr>
<td>Leather Seats</td>
<?php if($result->LeatherSeats==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else { ?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
</tr>

<tr>
<td>Central Locking</td>
<?php if($result->CentralLocking==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else { ?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
</tr>

<tr>
<td>Power Door Locks</td>
<?php if($result->PowerDoorLocks==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else { ?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
                    </tr>
                    <tr>
<td>Brake Assist</td>
<?php if($result->BrakeAssist==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php  } else { ?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
</tr>

<tr>
<td>Driver Airbag</td>
<?php if($result->DriverAirbag==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else { ?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
 </tr>
 
 <tr>
 <td>Passenger Airbag</td>
 <?php if($result->PassengerAirbag==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else {?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
</tr>

<tr>
<td>Crash Sensor</td>
<?php if($result->CrashSensor==1)
{
?>
<td><i class="fa fa-check" aria-hidden="true"></i></td>
<?php } else { ?>
<td><i class="fa fa-close" aria-hidden="true"></i></td>
<?php } ?>
</tr>

                  </tbody>
                </table>
              </div>
            </div>
          </div>
          
        </div>
<?php }} ?>
   
      </div>
      
      <!--Side-Bar-->
      <aside class="col-md-3">
      
        <div class="share_vehicle">
                  <li>
                  <p>Share: <a href="#"><i class="fa fa-facebook-square" aria-hidden="true"></i></a>
                  <a href="https://x.com/yourprofile" target="_blank">
        <svg width="15" height="15" viewBox="0 0 22 22">
            <path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
        </svg>
    </a><a href="#"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a> <p>
</li> 

        <div class="sidebar_widget">
          <div class="widget_heading">
            <h5 style="color: white;"><i class="fa fa-envelope" aria-hidden="true" style="color: white;"></i> Book Now</h5>
          </div>
          <form method="post" id="bookingForm">
            <div class="form-group">
              <label for="fromdate"><i class="fa fa-calendar"></i> From Date:</label>
              <div class="date-picker-wrapper">
                  <input type="text" class="form-control" name="fromdate" id="fromdate" placeholder="Select start date" required>
                  <div id="fromDateStatus" class="date-status"></div>
              </div>
            </div>
            <div class="form-group">
              <label for="todate"><i class="fa fa-calendar"></i> To Date:</label>
              <div class="date-picker-wrapper">
                  <input type="text" class="form-control" name="todate" id="todate" placeholder="Select end date" required>
                  <div id="toDateStatus" class="date-status"></div>
              </div>
            </div>
            <div id="availability-status" class="alert" style="display: none;"></div>
            <div class="date-legend">
                <div class="legend-item">
                    <div class="legend-color legend-available"></div>
                    <span>Available Dates</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color legend-unavailable"></div>
                    <span>Booked Dates</span>
                </div>
            </div>
            <div class="booking-summary" style="margin: 15px 0; padding: 15px; background: #f9f9f9; border-radius: 5px;">
              <p><strong>Price per day:</strong> Rs.<?php echo htmlentities($result->PricePerDay);?></p>
              <p><strong>Duration:</strong> <span id="numberOfDays">0 days</span></p>
              <p><strong>Total Amount:</strong> <span id="totalAmount">Rs. 0</span></p>
            </div>
            <div class="form-group">
              <label for="message">Message:</label>
              <textarea rows="4" class="form-control" name="message" id="message" placeholder="Message" required></textarea>
            </div>
            <?php if($_SESSION['login']) { ?>
              <div class="form-group">
                <input type="submit" class="btn" name="submit" id="submit" value="Book Now">
              </div>
            <?php } else { ?>
              <a href="#loginform" class="btn btn-xs uppercase" data-toggle="modal" data-dismiss="modal">Login For Book</a>
            <?php } ?>
          </form>
        </div>

        <!-- Update the Booking Summary styling -->
        <style>
        .booking-summary {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #333; /* Ensure text is dark */
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .booking-summary h4 {
            margin-top: 0;
            margin-bottom: 15px;
            color: #333;
            font-weight: 600;
        }
        .booking-summary p {
            margin-bottom: 10px;
            color: #333; /* Ensure text is dark */
            font-size: 14px;
        }
        .booking-summary strong {
            color: #333;
            font-weight: 600;
        }
        .widget_heading h5 {
            color: #333 !important; /* Override any other color settings */
            background: #f9f9f9;
            padding: 10px 15px;
            margin: 0;
            border-bottom: 1px solid #e5e5e5;
        }
        .widget_heading h5 i {
            color: #333 !important; /* Override any other color settings */
            margin-right: 5px;
        }
        .sidebar_widget {
            background: #ffffff;
            border: 1px solid #e5e5e5;
            margin-bottom: 20px;
        }
        </style>

        <div class="sidebar_widget">
            <div class="widget_heading">
                <h5><i class="fa fa-calculator" aria-hidden="true"></i> Booking Summary</h5>
            </div>
            <div class="booking-summary">
                <p><strong>Price per day:</strong> <span style="color: #333;">Rs.<?php echo htmlentities($result->PricePerDay);?></span></p>
                <p><strong>Duration:</strong> <span style="color: #333;" id="numberOfDays2">0 days</span></p>
                <p><strong>Total Amount:</strong> <span style="color: #333;" id="totalAmount2">Rs. 0</span></p>
            </div>
        </div>
      </aside>
      <!--/Side-Bar--> 
    </div>
    
    <div class="space-20"></div>
    <div class="divider"></div>
    
    <!--Similar-Cars-->
    <div class="similar_cars">
      <h3>Similar Cars</h3>
      <div class="row">
<?php 
$bid=$_SESSION['brndid'];
$sql="SELECT tblvehicles.VehiclesTitle,tblbrands.BrandName,tblvehicles.PricePerDay,tblvehicles.FuelType,tblvehicles.ModelYear,tblvehicles.id,tblvehicles.SeatingCapacity,tblvehicles.VehiclesOverview,tblvehicles.Vimage1 from tblvehicles join tblbrands on tblbrands.id=tblvehicles.VehiclesBrand where tblvehicles.VehiclesBrand=:bid";
$query = $dbh -> prepare($sql);
$query->bindParam(':bid',$bid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{ ?>      
        <div class="col-md-3 grid_listing">
          <div class="product-listing-m gray-bg">
            <div class="product-listing-img"> <a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>"><img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" class="img-responsive" alt="image" /> </a>
            </div>
            <div class="product-listing-content">
              <h5><a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>"><?php echo htmlentities($result->BrandName);?> , <?php echo htmlentities($result->VehiclesTitle);?></a></h5>
              <p class="list-price">Rs.<?php echo htmlentities($result->PricePerDay);?></p>
          
              <ul class="features_list">
                
             <li><i class="fa fa-user" aria-hidden="true"></i><?php echo htmlentities($result->SeatingCapacity);?> seats</li>
                <li><i class="fa fa-calendar" aria-hidden="true"></i><?php echo htmlentities($result->ModelYear);?> model</li>
                <li><i class="fa fa-car" aria-hidden="true"></i><?php echo htmlentities($result->FuelType);?></li>
              </ul>
            </div>
          </div>
        </div>
 <?php }} ?>       

      </div>
    </div>
    <!--/Similar-Cars--> 
    
  </div>
</section>
<!--/Listing-detail--> 

<!--Footer -->
<?php include('includes/footer.php');?>
<!-- /Footer--> 

<!--Back to top-->
<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>
<!--/Back to top--> 

<!--Login-Form -->
<?php include('includes/login.php');?>
<!--/Login-Form --> 

<!--Register-Form -->
<?php include('includes/registration.php');?>

<!--/Register-Form --> 

<!--Forgot-password-Form -->
<?php include('includes/forgotpassword.php');?>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script> 
<script src="assets/js/interface.js"></script> 
<script src="assets/switcher/js/switcher.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/booking-calc.js"></script>

<script>
// Update the checkAvailability function
function checkAvailability() {
    var fromDate = document.getElementById('fromdate').value;
    var toDate = document.getElementById('todate').value;
    var vehicleId = <?php echo $_GET['vhid']; ?>;
    var statusDiv = document.getElementById('availability-status');
    var submitBtn = document.getElementById('submit');

    if(fromDate && toDate) {
        if(new Date(fromDate) >= new Date(toDate)) {
            statusDiv.className = 'alert alert-danger';
            statusDiv.style.display = 'block';
            statusDiv.innerHTML = 'End date must be after start date';
            submitBtn.disabled = true;
            return;
        }

        // Make an AJAX call to check availability
        $.ajax({
            type: "POST",
            url: "check_availability.php",
            data: {
                vehicle_id: vehicleId,
                from_date: fromDate,
                to_date: toDate
            },
            success: function(response) {
                statusDiv.style.display = 'block';
                if(response.available) {
                    statusDiv.className = 'alert alert-success';
                    statusDiv.innerHTML = 'Vehicle is available for selected dates';
                    submitBtn.disabled = false;
                } else {
                    statusDiv.className = 'alert alert-danger';
                    statusDiv.innerHTML = response.message;
                    submitBtn.disabled = true;
                }
            },
            error: function() {
                statusDiv.className = 'alert alert-danger';
                statusDiv.style.display = 'block';
                statusDiv.innerHTML = 'Error checking availability. Please try again.';
                submitBtn.disabled = true;
            }
        });
    }
}

// Set minimum date for date inputs
document.addEventListener('DOMContentLoaded', function() {
    var today = new Date().toISOString().split('T')[0];
    document.getElementById('fromdate').min = today;
    document.getElementById('todate').min = today;
});

// Add event listeners to date inputs
document.getElementById('fromdate').addEventListener('change', checkAvailability);
document.getElementById('todate').addEventListener('change', checkAvailability);

// Add form submission validation
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    var fromDate = document.getElementById('fromdate').value;
    var toDate = document.getElementById('todate').value;
    
    if(new Date(fromDate) >= new Date(toDate)) {
        e.preventDefault();
        alert('End date must be after start date');
        return false;
    }
});

// Update both sets of duration and total amount displays
function updateBookingSummary() {
    var fromDate = document.getElementById('fromdate').value;
    var toDate = document.getElementById('todate').value;
    var pricePerDay = <?php echo htmlentities($result->PricePerDay);?>;

    if(fromDate && toDate) {
        var start = new Date(fromDate);
        var end = new Date(toDate);
        start.setHours(0, 0, 0, 0);
        end.setHours(0, 0, 0, 0);
        
        // Calculate days difference (inclusive of both days)
        var diffTime = end - start;
        var days = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        
        if(days > 0) {
            var totalAmount = days * pricePerDay;
            // Update both sets of displays
            document.getElementById('numberOfDays').textContent = days + ' days';
            document.getElementById('numberOfDays2').textContent = days + ' days';
            document.getElementById('totalAmount').textContent = 'Rs. ' + totalAmount;
            document.getElementById('totalAmount2').textContent = 'Rs. ' + totalAmount;
        } else {
            document.getElementById('numberOfDays').textContent = '0 days';
            document.getElementById('numberOfDays2').textContent = '0 days';
            document.getElementById('totalAmount').textContent = 'Rs. 0';
            document.getElementById('totalAmount2').textContent = 'Rs. 0';
        }
    }
}

// Add event listeners for date changes
document.getElementById('fromdate').addEventListener('change', updateBookingSummary);
document.getElementById('todate').addEventListener('change', updateBookingSummary);

document.addEventListener('DOMContentLoaded', function() {
    let bookedDates = [];
    const vehicleId = <?php echo $_GET['vhid']; ?>;
    
    // Fetch booked dates from server
    fetch(`get_booked_dates.php?vehicle_id=${vehicleId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bookedDates = data.booked_dates;
                initializeDatePickers();
            }
        })
        .catch(error => console.error('Error fetching booked dates:', error));
    
    function initializeDatePickers() {
        const config = {
            minDate: "today",
            disable: bookedDates,
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "F j, Y",
            animate: true,
            static: true
        };

        const fromDatePicker = flatpickr("#fromdate", {
            ...config,
            onChange: function(selectedDates) {
                if (selectedDates[0]) {
                    toDatePicker.set('minDate', selectedDates[0]);
                    updateDateStatus();
                    updateBookingSummary();
                }
            }
        });

        const toDatePicker = flatpickr("#todate", {
            ...config,
            onChange: function(selectedDates) {
                if (selectedDates[0]) {
                    fromDatePicker.set('maxDate', selectedDates[0]);
                    updateDateStatus();
                    updateBookingSummary();
                }
            }
        });
    }

    function updateDateStatus() {
        const fromDate = document.getElementById('fromdate').value;
        const toDate = document.getElementById('todate').value;
        const fromStatus = document.getElementById('fromDateStatus');
        const toStatus = document.getElementById('toDateStatus');

        if (fromDate) {
            if (bookedDates.includes(fromDate)) {
                fromStatus.className = 'date-status unavailable';
                fromStatus.textContent = 'This date is not available';
            } else {
                fromStatus.className = 'date-status available';
                fromStatus.textContent = 'Date available';
            }
        }

        if (toDate) {
            if (bookedDates.includes(toDate)) {
                toStatus.className = 'date-status unavailable';
                toStatus.textContent = 'This date is not available';
            } else {
                toStatus.className = 'date-status available';
                toStatus.textContent = 'Date available';
            }
        }
    }
});
</script>

</body>
</html>