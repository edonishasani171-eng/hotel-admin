<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Hotel Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f4f4f4; color: #333; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .admin-header { margin-top: 80px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .form-container { background: white; padding: 20px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-radius: 8px; }
        .form-container h2 { margin-top: 0; }
        input, select { padding: 10px; margin: 5px 0; width: 100%; box-sizing: border-box; }
        .btn-submit { background-color: #f1c40f; color: black; padding: 10px 20px; border: none; cursor: pointer; font-weight: bold; transition: background-color 0.3s, transform 0.3s; border: 2px solid #f1c40f; }
        .btn-submit:hover { background-color: #2c3e50; color: white; transform: scale(1.05); border-color: #2c3e50; }
    </style>
</head>
<body>

    <nav class="navbar" style="background: #2c3e50; position: fixed;">
        <span class="logo">HOTEL PREMIUM - ADMIN</span>
    </nav>

    <div class="container">
        
        <div class="admin-header">
            <h1>Reservations Dashboard</h1>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    Action Successful!
                </div>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    Error: <?php echo htmlspecialchars($_GET['msg']); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Manual Reservation Form -->
        <div class="form-container">
            <h2>Manual Reservation (Phone Call)</h2>
            <form action="process_reservation.php" method="POST">
                
                <input type="hidden" name="source" value="admin">

                <label>Room:</label>
                <select name="room_id" required>
                    <?php
                    $room_sql = "SELECT * FROM rooms";
                    $room_result = $conn->query($room_sql);
                    while($room = $room_result->fetch_assoc()) {
                        echo "<option value='" . $room['id'] . "'>" . $room['room_number'] . " - " . $room['room_type'] . "</option>";
                    }
                    ?>
                </select>

                <div style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <label>Customer Name:</label>
                        <input type="text" name="customer_name" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Phone:</label>
                        <input type="text" name="customer_phone" required>
                    </div>
                </div>
                
                <div style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <label>Email:</label>
                        <input type="email" name="customer_email" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Date:</label>
                        <input type="date" name="reservation_date" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Book Room</button>
            </form>
        </div>

        <!-- Reservations List -->
        <h2>All Reservations</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Room</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Source</th>
                    <th>Booked On</th>
                    <th>Contact</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT res.*, r.room_number, r.room_type 
                        FROM reservations res 
                        JOIN rooms r ON res.room_id = r.id 
                        ORDER BY res.reservation_date DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["room_number"] . " (" . $row["room_type"] . ")</td>";
                        echo "<td>" . $row["customer_name"] . "</td>";
                        echo "<td>" . $row["reservation_date"] . "</td>";
                        echo "<td>" . ucfirst($row["source"]) . "</td>";
                        echo "<td>" . $row["created_at"] . "</td>";
                        echo "<td>" . $row["customer_phone"] . "<br>" . $row["customer_email"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No reservations found.</td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>

</body>
</html>
