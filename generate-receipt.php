<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Check if booking ID is provided
if(isset($_GET['booking_id'])) {
    $booking_id = intval($_GET['booking_id']);
    
    // Get booking, payment, and vehicle details
    $sql = "SELECT b.*, p.*, v.VehiclesTitle, v.PricePerDay, u.FullName, u.Address, u.City, u.Country 
            FROM tblbooking b
            JOIN tblpayments p ON p.booking_id = b.id
            JOIN tblvehicles v ON v.id = b.VehicleId
            JOIN tblusers u ON u.EmailId = b.userEmail
            WHERE b.id = :booking_id AND p.payment_status = 'confirmed'";
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':booking_id', $booking_id, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
    
    if($query->rowCount() > 0) {
        // Calculate rental duration and total amount
        $fromDate = strtotime($result->FromDate);
        $toDate = strtotime($result->ToDate);
        $days = round(($toDate - $fromDate) / (60 * 60 * 24)) + 1;
        $totalAmount = $days * $result->PricePerDay;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Receipt</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
        }
        .receipt {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .amount-section {
            margin-top: 20px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .print-btn {
            text-align: center;
            margin-top: 20px;
        }
        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>Car Rental Receipt</h1>
            <p>Receipt #: <?php echo sprintf('RCP%06d', $result->booking_id); ?></p>
            <p>Date: <?php echo date('d/m/Y'); ?></p>
        </div>

        <div class="info-section">
            <div class="info-grid">
                <div>
                    <h3>Customer Information</h3>
                    <p>Name: <?php echo htmlentities($result->FullName); ?></p>
                    <p>Address: <?php echo htmlentities($result->Address); ?></p>
                    <p>City: <?php echo htmlentities($result->City); ?></p>
                    <p>Country: <?php echo htmlentities($result->Country); ?></p>
                </div>
                <div>
                    <h3>Rental Information</h3>
                    <p>Vehicle: <?php echo htmlentities($result->VehiclesTitle); ?></p>
                    <p>From Date: <?php echo htmlentities($result->FromDate); ?></p>
                    <p>To Date: <?php echo htmlentities($result->ToDate); ?></p>
                    <p>Duration: <?php echo $days; ?> days</p>
                </div>
            </div>
        </div>

        <div class="amount-section">
            <h3>Payment Details</h3>
            <p>Price Per Day: Rs. <?php echo htmlentities($result->PricePerDay); ?></p>
            <p>Number of Days: <?php echo $days; ?></p>
            <p>Total Amount: Rs. <?php echo htmlentities($totalAmount); ?></p>
            <p>Payment Method: <?php echo htmlentities($result->payment_method); ?></p>
            <p>Transaction ID: <?php echo htmlentities($result->transaction_id); ?></p>
            <p>Payment Status: <?php echo htmlentities(ucfirst($result->payment_status)); ?></p>
            <p>Payment Date: <?php echo htmlentities($result->payment_date); ?></p>
        </div>

        <div class="print-btn">
            <button onclick="window.print()">Print Receipt</button>
        </div>
    </div>
</body>
</html>
<?php
    } else {
        echo "Invalid booking ID or payment not confirmed.";
    }
} else {
    echo "Booking ID not provided.";
}
?> 