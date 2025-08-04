<?php
session_start();
include('includes/config.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$vehicle_id = intval($_POST['vehicle_id']);
	$from_date = $_POST['from_date'];
	$to_date = $_POST['to_date'];
	
	// Validate dates
	if (strtotime($from_date) >= strtotime($to_date)) {
		echo json_encode(['available' => false, 'message' => 'End date must be after start date']);
		exit;
	}
	
	// Check for overlapping bookings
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
	$query->bindParam(':vehicleId', $vehicle_id, PDO::PARAM_INT);
	$query->bindParam(':fromDate', $from_date, PDO::PARAM_STR);
	$query->bindParam(':toDate', $to_date, PDO::PARAM_STR);
	$query->execute();
	
	$result = $query->fetch(PDO::FETCH_OBJ);
	
	echo json_encode([
		'available' => ($result->bookingCount == 0),
		'message' => ($result->bookingCount == 0) ? 'Vehicle is available' : 'Vehicle is not available for selected dates'
	]);
} else {
	echo json_encode(['error' => 'Invalid request method']);
}
?>
