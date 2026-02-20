<?php

require_once __DIR__ . '/config/db.php';



$bookingSuccess = false;

$bookingError = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {

    $name = trim($_POST['name'] ?? '');

    $email = trim($_POST['email'] ?? '');

    $phone = trim($_POST['phone'] ?? '');

    $event_type = trim($_POST['event_type'] ?? '');

    $event_date = $_POST['event_date'] ?? '';

    $event_location = trim($_POST['event_location'] ?? '');

    $message = trim($_POST['message'] ?? '');



    if ($name && $email && $phone && $event_type && $event_date && $event_location) {

        try {

            $stmt = $pdo->prepare("INSERT INTO bookings (name, email, phone, event_type, event_date, event_location, message, status, created_at) VALUES (:name, :email, :phone, :event_type, :event_date, :event_location, :message, 'Pending', NOW())");

            $stmt->execute([

                ':name' => $name,

                ':email' => $email,

                ':phone' => $phone,

                ':event_type' => $event_type,

                ':event_date' => $event_date,

                ':event_location' => $event_location,

                ':message' => $message,

            ]);

            $bookingSuccess = true;

        }
        catch (Exception $e) {

            $bookingError = 'Sorry, there was an error submitting your booking. Please try again.';

        }

    }
    else {

        $bookingError = 'Please fill in all required fields.';

    }

}




require_once __DIR__ . '/includes/header.php';
?>

<?php

// Modular Components
include_once __DIR__ . '/includes/hero.php';
?>

<nav class="main-nav" id="mainNav">
    <div class="container nav-content">
        <div class="nav-logo">Protocol Agency</div>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="nav-links" id="navLinks">
            <a href="#home" class="nav-link">Home</a>
            <a href="#about" class="nav-link">About</a>
            <a href="#services" class="nav-link">Services</a>
            <a href="#gallery" class="nav-link">Gallery</a>
            <a href="#testimonials" class="nav-link">Testimonials</a>
            <a href="#contact" class="nav-link">Contact</a>
            <a href="login.php" class="nav-link">Login</a>
        </div>
    </div>
</nav>

<main>
    <?php
include_once __DIR__ . '/includes/about.php';
include_once __DIR__ . '/includes/services.php';
include_once __DIR__ . '/includes/gallery.php';
include_once __DIR__ . '/includes/testimonials.php';
include_once __DIR__ . '/includes/contact.php';
?>
</main>

<!-- Scroll to Top Button -->
<button class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<?php
require_once __DIR__ . '/includes/footer.php';
?>

