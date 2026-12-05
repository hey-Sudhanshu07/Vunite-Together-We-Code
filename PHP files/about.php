<?php
require 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Vunite || Together We Code</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="partials/layout.css">
    <style>
        body {
            background: #f5f5f5;
        }
        .about-hero {
            background: linear-gradient(135deg, #1976D2, #00897B, #000);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        .about-hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .about-hero p {
            font-size: 1.2rem;
            margin: 0;
        }
        .about-section {
            padding: 60px 0;
        }
        .about-section h2,
        .about-box h3 {
            font-weight: 700;
            background: linear-gradient(135deg, #1976D2, #00897B, #000);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
        }
        .about-section h2 {
            font-size: 2rem;
            margin-bottom: 40px;
            text-align: center;
        }
        .about-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .about-box h3 {
            font-weight: 600;
            margin-bottom: 15px;
        }
        .about-box p {
            color: #555;
            line-height: 1.7;
            flex: 1;
        }
    </style>
</head>

<body>
    <?php require 'partials/_nav.php'; ?>

    <div class="about-hero">
        <div class="container">
           <h1 class="hero-title">Vunite</h1>
                    <h3 class="hero-lower">— Together We Code</h3>
                    <p class="hero-subtitle">Connect • Learn • Grow</p>
        </div>
    </div>

    <div class="about-section">
        <div class="container">
            <h2>Our Mission</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="about-box">
                        <h3><i class="fas fa-bullseye"></i> Our Vision</h3>
                        <p>We envision a vibrant community where developers of all skill levels connect, collaborate, and grow together. Vunite is a platform dedicated to fostering meaningful discussions, sharing knowledge, and supporting each other on the journey of continuous learning and innovation.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="about-box">
                        <h3><i class="fa-regular fa-circle-dot"></i> Our Goal</h3>
                        <p>Our goal is to create an inclusive and welcoming space where every developer's voice is heard. We aim to break down barriers to knowledge, celebrate diverse perspectives, and empower our community members to achieve their professional and personal growth.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="about-section" style="background: white;">
        <div class="container">
            <h2>Why Choose Vunite?</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="about-box">
                        <h3><i class="fas fa-users"></i> Active Community</h3>
                        <p>Join thousands of passionate developers sharing expertise and helping each other solve real-world problems every day.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-box">
                        <h3><i class="fas fa-lightbulb"></i> Knowledge Hub</h3>
                        <p>Access curated discussions and solutions across all programming languages, frameworks, and technologies.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-box">
                        <h3><i class="fas fa-shield-alt"></i> Safe Environment</h3>
                        <p>A moderated, respectful community focused on quality content and meaningful interactions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="about-section">
        <div class="container">
            <h2>Our Values</h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="about-box text-center">
                        <h3><i class="fas fa-handshake"></i> Collaboration</h3>
                        <p>Together we achieve more.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="about-box text-center">
                        <h3><i class="fas fa-book"></i> Learning</h3>
                        <p>Continuous growth always.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="about-box text-center">
                        <h3><i class="fas fa-star"></i> Excellence</h3>
                        <p>Quality in everything.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="about-box text-center">
                        <h3><i class="fas fa-globe"></i> Inclusivity</h3>
                        <p>All are welcome here.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require 'partials/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
