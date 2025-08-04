<?php
session_start();
include('includes/config.php');
header('Content-Type: application/json');

if(isset($_GET['vehicle_id'])) {
    $vehicle_id = intval($_GET['vehicle_id']);
    
    // Get all confirmed bookings for this vehicle
    $sql = "SELECT FromDate, ToDate 
            FROM tblbooking 
            WHERE VehicleId = :vehicle_id 
            AND Status = 1"; // Only get confirmed bookings
    
    $query = $dbh->prepare($sql);
    $query->bindParam(':vehicle_id', $vehicle_id, PDO::PARAM_INT);
    $query->execute();
    $bookings = $query->fetchAll(PDO::FETCH_ASSOC);
    
    $booked_dates = array();
    
    // Create array of all booked dates
    foreach($bookings as $booking) {
        $start = new DateTime($booking['FromDate']);
        $end = new DateTime($booking['ToDate']);
        $interval = new DateInterval('P1D'); // 1 day interval
        $date_range = new DatePeriod($start, $interval, $end->modify('+1 day'));
        
        foreach($date_range as $date) {
            $booked_dates[] = $date->format('Y-m-d');
        }
    }
    
    echo json_encode(array(
        'success' => true,
        'booked_dates' => array_values(array_unique($booked_dates))
    ));
} else {
    echo json_encode(array(
        'success' => false,
        'message' => 'Vehicle ID not provided'
    ));
}
?> 