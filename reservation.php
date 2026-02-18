<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve a Room - Hotel Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { 
            background: #f4f4f4; 
            color: #333; 
            padding-bottom: 50px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .intro {
            text-align: center;
            margin-top: 20px; 
            margin-bottom: 50px;
        }
        .intro h1 {
            color: #2c3e50;
            font-size: 3rem;
        }
        .intro p {
            color: #2c3e50;
        }
        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        .room-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .room-card:hover {
            transform: translateY(-5px);
        }
        .room-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .room-details {
            padding: 20px;
        }
        .room-details h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        .price {
            color: #e67e22;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 10px;
            display: block;
        }
        .btn-book {
            display: block;
            width: 100%;
            padding: 10px;
            background: #2c3e50;
            color: white;
            border: none;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1rem;
            margin-top: 15px;
        }
        .btn-book:hover {
            background: #34495e;
        }
        
        /* Modal for Booking */
        #bookingModal {
            display: none; 
            position: fixed; 
            z-index: 100; 
            padding-top: 100px; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0,0,0,0.6); 
        }
        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 30px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 10px;
            position: relative;
        }
        .close {
            color: #aaaaaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: #000;
        }
        form input, form select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-home {
            display: inline-block;
            padding: 10px 20px;
            background: #2c3e50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
            transition: background-color 0.3s, transform 0.3s;
            border: 2px solid #2c3e50;
        }
        .btn-home:hover {
            background-color: transparent;
            color: #2c3e50;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">HOTEL PREMIUM</a>
    </nav>

    <div class="back-btn-container">
        <a href="index.php" class="btn-home">Back to Home</a>
    </div>

    <div class="container" style="margin-top: 20px;">
        <div class="intro">
            <h1>Our Rooms</h1>
            <p>Choose your perfect stay.</p>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    Reservation Successful! We look forward to seeing you.
                </div>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    Error: <?php echo htmlspecialchars($_GET['msg']); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="room-grid">
            <?php
            $sql = "SELECT * FROM rooms";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="room-card">';
                    echo '<img src="' . $row["image"] . '" alt="' . $row["room_type"] . '" class="room-img">';
                    echo '<div class="room-details">';
                    echo '<h3>' . $row["room_type"] . '</h3>';
                    echo '<span class="price">$' . $row["price"] . ' / night</span>';
                    echo '<p>' . $row["description"] . '</p>';
                    echo '<button class="btn-book" onclick="openBooking(' . $row["id"] . ', \'' . $row["room_type"] . '\')">Book Now</button>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p>No rooms available.</p>";
            }
            ?>
        </div>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal">
        <div class="modal-content">
            <span class="close" onclick="closeBooking()">&times;</span>
            <h2 id="modal-room-title">Book Room</h2>
            <form action="process_reservation.php" method="POST">
                <input type="hidden" id="room_id" name="room_id">
                
                <label for="name">Full Name</label>
                <input type="text" id="name" name="customer_name" required>

                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="customer_phone" required>

                <label for="email">Email Address</label>
                <input type="email" id="email" name="customer_email" required>

                <label for="date">Reservation Date</label>
                <input type="date" id="date" name="reservation_date" min="<?php echo date('Y-m-d'); ?>" required>

                <button type="submit" class="btn-book" style="background-color: #f1c40f; color: black; font-weight: bold;">Confirm Reservation</button>
            </form>
        </div>
    </div>

    <script>
        var modal = document.getElementById("bookingModal");
        var roomInput = document.getElementById("room_id");
        var title = document.getElementById("modal-room-title");

        function openBooking(id, roomName) {
            modal.style.display = "block";
            roomInput.value = id;
            title.innerText = "Book: " + roomName;
        }

        function closeBooking() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                closeBooking();
            }
        }
    </script>

</body>
</html>
