<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['login'])==0) {
    header('location:index.php');
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = intval($_POST['booking_id']);
    $amount = floatval($_POST['amount']);
    $payment_method = $_POST['payment_method'];
    $transaction_id = $_POST['transaction_id'];
    $payment_status = 'pending'; // Initial status is pending until admin confirms
    
    try {
        // Start transaction
        $dbh->beginTransaction();
        
        // Check if payment already exists
        $check_sql = "SELECT id FROM tblpayments WHERE booking_id = :booking_id";
        $check_query = $dbh->prepare($check_sql);
        $check_query->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $check_query->execute();
        
        if($check_query->rowCount() == 0) {
            // Insert new payment record
            $sql = "INSERT INTO tblpayments (booking_id, amount, payment_method, transaction_id, payment_status) 
                    VALUES (:booking_id, :amount, :payment_method, :transaction_id, :payment_status)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
            $query->bindParam(':amount', $amount, PDO::PARAM_STR);
            $query->bindParam(':payment_method', $payment_method, PDO::PARAM_STR);
            $query->bindParam(':transaction_id', $transaction_id, PDO::PARAM_STR);
            $query->bindParam(':payment_status', $payment_status, PDO::PARAM_STR);
            
            $query->execute();
            
            $dbh->commit();
            
            $_SESSION['msg'] = "Payment submitted successfully. Waiting for admin confirmation.";
            header('location:my-booking.php');
            exit();
        } else {
            $dbh->rollBack();
            $_SESSION['error'] = "Payment already exists for this booking.";
            header('location:my-booking.php');
            exit();
        }
    } catch(PDOException $e) {
        $dbh->rollBack();
        $_SESSION['error'] = "Error processing payment: " . $e->getMessage();
        header('location:my-booking.php');
        exit();
    }
} else {
    header('location:my-booking.php');
    exit();
} 