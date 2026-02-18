<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Premium - Luxury Stays</title>
    <!-- Google Fonts for Premium Look -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#2c3e50">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="apple-touch-icon" href="image/icon.hotel.jpg">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="index.php" class="logo">HOTEL PREMIUM</a>
    </nav>

    <!-- Hero Section -->
    <div class="hero hidden-el slide-down">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1>PREMIUM</h1>
            <p>Experience Luxury Like Never Before</p>
            <a href="reservation.php" class="btn-reserve">RESERVE A ROOM</a>
        </div>
    </div>

    <!-- Info Section -->

    <!-- Featured Rooms Gallery -->
    <div class="featured-section">
        <div class="gallery">
            <?php
            $sql = "SELECT * FROM rooms LIMIT 6";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
                <div class="gallery-item hidden-el slide-up" onclick="openModal(<?= $row['id'] ?>, '<?= htmlspecialchars($row['room_type']) ?>', <?= $row['price'] ?>)">
                    <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['room_type']) ?>" class="product-img">
                    <h3><?= htmlspecialchars($row['room_type']) ?></h3>
                    <p class="price">$<?= $row['price'] ?>/night</p>
                    <button class="btn-reserve small-btn">Book Now</button>
                </div>
            <?php
                }
            }
            ?>
        </div>
    </div>


            ?>
        </div>
    </div>

    <!-- Alternating Feature Section -->
    <div class="feature-container">
        <!-- Row 1: Text Left, Image Right -->
        <div class="feature-row">
            <div class="feature-text hidden-el slide-left">
                <h2>Exquisite Interiors</h2>
                <p>Step into a world of refined elegance. Our interiors are designed with meticulous attention to detail, combining modern luxury with timeless comfort to ensure your stay is nothing short of perfection.</p>
            </div>
            <div class="feature-image hidden-el slide-right">
                <img src="image/inside.hotel.jpg" alt="Hotel Interior">
            </div>
        </div>

        <!-- Row 2: Image Left, Text Right (Reverse) -->
        <div class="feature-row reverse">
            <div class="feature-text hidden-el slide-right">
                <h2>Relax by the Pool</h2>
                <p>Unwind in our stunning outdoor pool area. Whether you want to swim a few laps or simply soak up the sun with a refreshing cocktail, our poolside oasis is the perfect escape from the everyday.</p>
            </div>
            <div class="feature-image hidden-el slide-left">
                <img src="image/pool.outside.avif" alt="Outdoor Pool">
            </div>
        </div>

        <!-- Row 3: Text Left, Image Right -->
        <div class="feature-row">
            <div class="feature-text hidden-el slide-left">
                <h2>Premium Suites</h2>
                <p>Experience the pinnacle of luxury in our premium suites. Featuring spacious living areas, breathtaking views, and top-tier amenities, our suites offer an unparalleled level of comfort and style.</p>
            </div>
            <div class="feature-image hidden-el slide-right">
                <img src="image/suite.room.jpg" alt="Premium Suite">
            </div>
        </div>
    </div>

      <div class="info-section">
        <div class="info-box hidden-el slide-up">
            <h3>About Us</h3>
            <p>Welcome to Hotel Premium, where elegance meets comfort. <br>Enjoy our world-class amenities and breathtaking views.</p>
        </div>
        <div class="info-box hidden-el slide-up">
            <h3>Contact Numbers</h3>
            <p>+1 (555) 123-4567</p>
            <p>+1 (555) 987-6543</p>
        </div>
        <div class="info-box hidden-el slide-up">
            <h3>Email Us</h3>
            <p>info@hotelpremium.com</p>
            <p>reservations@hotelpremium.com</p>
        </div>
    </div>


    <!-- Reservation Modal -->
    <div id="reservationModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Complete Your Reservation</h2>
            <div id="modal-room-details"></div>
            <form action="process_reservation.php" method="POST">
                <input type="hidden" id="modal-room-id" name="room_id">
                
                <label for="customer_name">Full Name</label>
                <input type="text" id="customer_name" name="customer_name" required>
                
                <label for="customer_phone">Phone Number</label>
                <input type="text" id="customer_phone" name="customer_phone" required>
                
                <label for="customer_email">Email Address</label>
                <input type="email" id="customer_email" name="customer_email" required>
                
                <label for="reservation_date">Date of Stay</label>
                <input type="date" id="reservation_date" name="reservation_date" required min="<?php echo date('Y-m-d'); ?>">
                
                <button type="submit" class="btn-reserve submit-btn">Confirm Reservation</button>
            </form>
        </div>
    </div>

    <script>
        // Get the modal
        var modal = document.getElementById("reservationModal");

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];

        // Function to open the modal
        function openModal(roomId, roomType, price) {
            modal.style.display = "block";
            document.getElementById("modal-room-id").value = roomId;
            document.getElementById("modal-room-details").innerHTML = "<h3>" + roomType + "</h3><p class='price'>$" + price + "/night</p>";
        }

        // When the user clicks on <span> (x), close the modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        // Intersection Observer for Animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show-el');
                } else {
                    entry.target.classList.remove('show-el'); // Remove class to repeat animation
                }
            });
        });

        const hiddenElements = document.querySelectorAll('.hidden-el');
        hiddenElements.forEach((el) => observer.observe(el));

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('sw.js')
                    .then(reg => console.log('Service Worker registered'))
                    .catch(err => console.log('Service Worker registration failed', err));
            });
        }
    </script>
</body>
</html>
