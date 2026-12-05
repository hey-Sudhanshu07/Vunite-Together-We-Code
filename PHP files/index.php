<?php
require 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home || Vunite - Together We Code</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="partials/layout.css">
    <link rel="stylesheet" href="partials/home.css">
    
</head>

<body>
    <?php require 'partials/_nav.php'; ?>

    <!-- Hero Carousel -->
    <div id="heroCarousel" class="carousel slide" data-ride="carousel" data-interval="false">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="images/techbanner.png" class="d-block w-100" alt="PHP Development" style="height: 500px; object-fit: cover;">
                <div class="carousel-caption">
                    <h1 class="hero-title">Welcome to Vunite</h1>
                    <h3 class="hero-lower">— Together We Code</h3>
                    <hr>
                    <p class="hero-subtitle">Connect • Learn • Grow</p>
                    <p class="hero-desc">The premium platform for developers to connect, share knowledge, and build together.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="images/python_banner.png" class="d-block w-100" alt="Python Programming" style="height: 500px; object-fit: cover;">
                <div class="carousel-caption">
                    <h1 class="hero-title">Master Python</h1>
                    <p class="hero-subtitle">From Beginner to Expert</p>
                    <p class="hero-desc">Join discussions, share projects, and learn from the community.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="images/js_banner.png" class="d-block w-100" alt="JavaScript Development" style="height: 500px; object-fit: cover;">
                <div class="carousel-caption">
                    <h1 class="hero-title">JavaScript Universe</h1>
                    <p class="hero-subtitle">Frontend • Backend • Full Stack</p>
                    <p class="hero-desc">Explore the vast world of JavaScript technologies and frameworks.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="images/java_banner.png" class="d-block w-100" alt="Java Programming" style="height: 500px; object-fit: cover;">
                <div class="carousel-caption">
                    <h1 class="hero-title">Enterprise Java</h1>
                    <p class="hero-subtitle">Robust • Scalable • Professional</p>
                    <p class="hero-desc">Build enterprise-grade applications with Java and Spring.</p>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
        <ol class="carousel-indicators">
            <li data-target="#heroCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#heroCarousel" data-slide-to="1"></li>
            <li data-target="#heroCarousel" data-slide-to="2"></li>
            <li data-target="#heroCarousel" data-slide-to="3"></li>
        </ol>
    </div>

    <!-- Categories Section -->
    <div class="categories-section">
        <div class="container-lg">
            <div class="section-header">
                <h2>Explore Categories</h2>
                <div class="live-badge"><i class="fas fa-circle"></i> Active Discussions</div>
            </div>

            <div class="categories-container">
                <?php require 'partials/card.php'; ?>
            </div>
        </div>
    </div>

    <?php require 'partials/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        // Delay carousel auto-start for 5 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('#heroCarousel').carousel({
                    interval: 4000, // Change slide every 4 seconds
                    pause: 'hover'
                });
            }, 5000); // Start after 5 seconds
        });
    </script>
</body>

</html>
