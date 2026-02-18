<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_id = $_POST['room_id'];
    $customer_name = $_POST['customer_name'];
    $customer_phone = $_POST['customer_phone'];
    $customer_email = $_POST['customer_email'];
    $reservation_date = $_POST['reservation_date'];
    $source = isset($_POST['source']) ? $_POST['source'] : 'online'; // Admin can set source

    // Check for double booking
    $check_sql = "SELECT id FROM reservations WHERE room_id = ? AND reservation_date = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("is", $room_id, $reservation_date);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Room already reserved
        $msg = "The room is already reserved on this date. Please choose another date or room.";
        if($source == 'admin') { 
             header("Location: admin.php?status=error&msg=" . urlencode($msg));
        } else {
             header("Location: reservation.php?status=error&msg=" . urlencode($msg));
        }
    } else {
        // Proceed with reservation
        $insert_sql = "INSERT INTO reservations (room_id, customer_name, customer_phone, customer_email, reservation_date, source) VALUES (?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("isssss", $room_id, $customer_name, $customer_phone, $customer_email, $reservation_date, $source);

        if ($insert_stmt->execute()) {
            if($source == 'admin') {
                header("Location: admin.php?status=success");
            } else {
                header("Location: reservation.php?status=success");
            }
        } else {
            $msg = "Error: " . $conn->error;
            if($source == 'admin') {
                header("Location: admin.php?status=error&msg=" . urlencode($msg));
            } else {
                header("Location: reservation.php?status=error&msg=" . urlencode($msg));
            }
        }
        $insert_stmt->close();
    }
    $stmt->close();
    $conn->close();
}
?>
