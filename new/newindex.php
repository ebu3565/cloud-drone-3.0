<?php 
session_start(); // THIS MUST BE AT THE VERY TOP OF THE FILE
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Cloud Drone - Emergency Response System</title>
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --accent: #4cc9f0;
            --dark: #1b263b;
            --light: #f8f9fa;
            --danger: #f72585;
            --success: #4ad66d;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
            color: #333;
            padding-top: 80px; /* Added for fixed navbar */
        }
        
        /* Navigation */
        .site-navbar {
            background: white;
            box-shadow: 0 2px 30px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }
        
        .site-navbar.scrolled {
            padding: 10px 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }
        
        .site-logo a {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }
        
        .site-logo a:hover {
            color: var(--secondary);
        }
        
        /* Logo Image Styles */
        .logo-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
            border: 2px solid var(--primary);
        }
        
        .site-menu {
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .site-menu > li {
            display: inline-block;
            margin: 0 5px;
            position: relative;
        }
        
        .site-menu > li > a {
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 10px 12px;
            border-radius: 5px;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }
        
        .site-menu > li > a:hover,
        .site-menu > li > a.active {
            color: var(--primary);
        }
        
        .site-menu > li > a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--primary);
            bottom: 5px;
            left: 12px;
            transition: width 0.3s ease;
        }
        
        .site-menu > li > a:hover:after,
        .site-menu > li > a.active:after {
            width: calc(100% - 24px);
        }
        
        /* Dropdown Menu */
        .has-children .dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 200px;
            background: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            padding: 8px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            z-index: 999;
        }
        
        .has-children:hover .dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown li {
            display: block;
            margin: 0;
        }
        
        .dropdown li a {
            display: block;
            padding: 8px 16px;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        
        .dropdown li a:hover {
            background: rgba(67, 97, 238, 0.05);
            color: var(--primary);
            padding-left: 20px;
        }
        
        /* CTA Buttons */
        .btn-outline-custom {
            border: 2px solid var(--primary);
            color: var(--primary);
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 6px 12px;
            border-radius: 5px;
            display: inline-flex;
            align-items: center;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        
        .btn-outline-custom:hover {
            background: var(--primary);
            color: white;
            text-decoration: none;
        }
        
        .btn-primary-custom {
            background: var(--primary);
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 6px 12px;
            border-radius: 5px;
            display: inline-flex;
            align-items: center;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        
        .btn-primary-custom:hover {
            background: var(--secondary);
            color: white;
            text-decoration: none;
        }
        
        /* CTA Buttons Container */
        .cta-buttons {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
        }
        
        .cta-buttons .btn {
            margin-left: 8px;
        }
        
        /* Mobile Menu Toggle */
        .site-menu-toggle {
            color: var(--dark);
            font-size: 1.3rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .site-menu-toggle:hover {
            background: rgba(0,0,0,0.05);
        }
        
        /* Mobile Menu */
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .site-mobile-menu {
            position: fixed;
            top: 0;
            right: -280px;
            width: 280px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
            transition: right 0.3s ease;
            z-index: 1000;
            padding: 15px;
            overflow-y: auto;
        }
        
        .site-mobile-menu.active {
            right: 0;
        }
        
        .site-mobile-menu-header {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
        }
        
        .site-mobile-menu-close {
            font-size: 1.3rem;
            cursor: pointer;
            color: var(--dark);
            transition: all 0.3s ease;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        .site-mobile-menu-close:hover {
            background: rgba(0,0,0,0.05);
        }
        
        .site-mobile-menu .site-menu {
            display: block;
            padding: 0;
        }
        
        .site-mobile-menu .site-menu li {
            display: block;
            margin: 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .site-mobile-menu .site-menu li a {
            padding: 12px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.95rem;
        }
        
        .site-mobile-menu .dropdown {
            display: none;
            padding-left: 12px;
        }
        
        .site-mobile-menu .dropdown li {
            border-bottom: none;
        }
        
        .site-mobile-menu .dropdown li a {
            padding: 10px 0;
            font-size: 0.85rem;
            color: #666;
        }
        
        .mobile-cta-buttons {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
        }
        
        .mobile-cta-buttons a {
            margin-bottom: 12px;
            text-align: center;
            width: 100%;
            font-size: 0.9rem;
            padding: 8px 12px;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .dropdown li {
            animation: fadeIn 0.3s ease forwards;
        }
        
        .dropdown li:nth-child(1) { animation-delay: 0.1s; }
        .dropdown li:nth-child(2) { animation-delay: 0.2s; }
        .dropdown li:nth-child(3) { animation-delay: 0.3s; }
        .dropdown li:nth-child(4) { animation-delay: 0.4s; }
        .dropdown li:nth-child(5) { animation-delay: 0.5s; }
        
        /* Responsive Adjustments */
        @media (max-width: 1199.98px) {
            .site-menu > li {
                margin: 0 4px;
            }
            
            .site-menu > li > a {
                padding: 8px 10px;
                font-size: 0.9rem;
            }
            
            .btn-outline-custom,
            .btn-primary-custom {
                padding: 5px 10px;
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 991.98px) {
            .site-navigation {
                display: none;
            }
            
            .right-cta-menu {
                justify-content: flex-end;
            }
        }
        
        @media (max-width: 767.98px) {
            body {
                padding-top: 70px;
            }
            
            .site-navbar {
                padding: 10px 0;
            }
            
            .site-logo a {
                font-size: 1.3rem;
            }
            
            .logo-img {
                width: 32px;
                height: 32px;
            }
        }
        
        /* No scroll when menu is open */
        body.menu-open {
            overflow: hidden;
        }
        
        /* Container adjustments */
        .container-fluid {
            padding-left: 15px;
            padding-right: 15px;
        }
        
        /* Ensure navbar items don't wrap on medium screens */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .site-menu > li > a {
                padding: 8px 8px;
                font-size: 0.88rem;
            }
            
            .btn-outline-custom,
            .btn-primary-custom {
                padding: 5px 8px;
                font-size: 0.82rem;
            }
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: -80px; /* Offset the fixed navbar */
        }
        
        .hero video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: -1;
        }
        
        .hero-content {
            max-width: 800px;
            padding: 20px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .hero .btn {
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 30px;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        
        .hero .btn-primary {
            background: var(--primary);
            border: none;
        }
        
        .hero .btn-primary:hover {
            background: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        
        /* About Section */
        .about-section {
            padding: 80px 0;
            background: white;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title h1:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background: var(--primary);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .section-title p {
            font-size: 1.1rem;
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Posts Section */
        .posts-section {
            padding: 60px 0;
            background: #f9f9f9;
        }
        
        .post-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 30px;
        }
        
        .post-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .post-img {
            height: 250px;
            overflow: hidden;
        }
        
        .post-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .post-card:hover .post-img img {
            transform: scale(1.1);
        }
        
        .post-content {
            padding: 25px;
        }
        
        .post-content h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
        }
        
        .post-content p {
            color: #666;
            margin-bottom: 20px;
        }
        
        .read-more {
            color: var(--primary);
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        
        .read-more i {
            margin-left: 5px;
            transition: transform 0.3s ease;
        }
        
        .read-more:hover {
            color: var(--secondary);
        }
        
        .read-more:hover i {
            transform: translateX(5px);
        }
        
        /* Footer */
        .footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 0;
        }
        
        .footer h5 {
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
        }
        
        .footer h5:after {
            content: '';
            position: absolute;
            width: 40px;
            height: 2px;
            background: var(--primary);
            bottom: -10px;
            left: 0;
        }
        
        .footer p {
            color: #bbb;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #bbb;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
        }
        
        .social-icons a {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            background: rgba(0, 0, 0, 0.2);
            padding: 20px 0;
            margin-top: 40px;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .section-title h1 {
                font-size: 2rem;
            }
            
            .post-card {
                margin-bottom: 20px;
            }
        }
        
        @media (max-width: 576px) {
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .hero .btn {
                padding: 10px 20px;
                font-size: 1rem;
            }
            
            .section-title h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>

   <!-- Navigation -->
   <header class="site-navbar">
      <div class="container-fluid">
        <div class="row align-items-center no-gutters">
          <div class="site-logo col-6 col-md-2">
            <a href="newindex.php" class="d-flex align-items-center">
              <img src="images/Leonardo_Phoenix_10_Design_a_modern_sleek_logo_for_a_tech_comp_2.jpg" alt="Cloud Drone Logo" class="logo-img">
              <span>Cloud Drone</span>
            </a>
          </div>

          <nav class="mx-auto site-navigation col-md-6 d-none d-lg-block">
            <ul class="site-menu js-clone-nav ml-0 pl-0">
              <li><a href="newindex.php">Home</a></li>
              <li class="has-children">
                <a>Features <i class="fas fa-chevron-down ml-1" style="font-size: 0.7rem;"></i></a>
                <ul class="dropdown">
                  <li><a href="newcall for drone.html">Flood Section</a></li>
                  <li><a href="fire.php">Fire Section</a></li>
                </ul>
              </li>
              <li class="has-children">
                <a>Services <i class="fas fa-chevron-down ml-1" style="font-size: 0.7rem;"></i></a>
                <ul class="dropdown">
                  <li><a href="newweather.html">Weather Forecast</a></li>
                  <li><a href="floodforcast.html">Flood Forecast</a></li>
                </ul>
              </li>
              <li class="has-children">
                <a>Pages <i class="fas fa-chevron-down ml-1" style="font-size: 0.7rem;"></i></a>
                <ul class="dropdown">
                  <li><a href="about us.php">About US</a></li>
                  <li><a href="Volunteer.php">Volunteer Jobs</a></li>
                  <li><a href="Review.php">User Reviews</a></li>
                  <li><a href="faq.php" class="active">FAQ</a></li>
                </ul>
              </li>
              <li><a href="donation.html">Donate</a></li>
              <li><a href="contact.php">Contact</a></li>
            </ul>
          </nav>
          
          <div class="right-cta-menu text-right col-6 col-md-2 d-flex align-items-center justify-content-end">
            <div class="cta-buttons ml-auto d-none d-lg-flex">
              <a href="../Register_page.php" class="btn btn-outline-custom">
                <i class="fas fa-user-plus mr-1"></i> Register
              </a>
              <a href="../login_page.php" class="btn btn-primary-custom ml-2">
                <i class="fas fa-sign-in-alt mr-1"></i> Login
              </a>
            </div>
            <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-lg-none ml-3">
              <i class="fas fa-bars"></i>
            </a>
          </div>
        </div>
      </div>
    </header>

    <!-- Mobile Menu Overlay and Menu -->
    <div class="mobile-menu-overlay"></div>
    <div class="site-mobile-menu">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close js-menu-toggle">
          <i class="fas fa-times"></i>
        </div>
      </div>
      <div class="site-mobile-menu-body">
        <ul class="site-menu">
          <li><a href="newindex.php">Home</a></li>
          <li class="has-children">
            <a>Features <i class="fas fa-chevron-down float-right mt-1"></i></a>
            <ul class="dropdown">
              <li><a href="newcall for drone.html">Flood Section</a></li>
              <li><a href="fire.php">Fire Section</a></li>
            </ul>
          </li>
          <li class="has-children">
            <a>Services <i class="fas fa-chevron-down float-right mt-1"></i></a>
            <ul class="dropdown">
              <li><a href="newweather.html">Weather Forecast</a></li>
              <li><a href="floodforcast.html">Flood Forecast</a></li>
            </ul>
          </li>
          <li class="has-children">
            <a>Pages <i class="fas fa-chevron-down float-right mt-1"></i></a>
            <ul class="dropdown">
              <li><a href="about us.php">About Us</a></li>
              <li><a href="Volunteer.php">Volunteer Jobs</a></li>
              <li><a href="review.php">User Reviews</a></li>
              <li><a href="faq.php" class="active">FAQ</a></li>
            </ul>
          </li>
          <li><a href="donation.html">Donate</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
        
        <div class="mobile-cta-buttons">
          <a href="../Register_page.php" class="btn btn-outline-custom">
            <i class="fas fa-user-plus mr-1"></i> Register
          </a>
          <a href="../login_page.php" class="btn btn-primary-custom">
            <i class="fas fa-sign-in-alt mr-1"></i> Login
          </a>
        </div>
      </div>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <video autoplay loop muted playsinline>
            <source src="images/video.mp4" type="video/mp4">
        </video>
        <div class="hero-content">
            <h1>Emergency Drone Response System</h1>
            <p class="lead mb-4">Providing rapid assistance during floods, wildfires, and droughts using advanced drone technology</p>
            <a href="call for drone.php" class="btn btn-primary btn-lg">
                <i class="fas fa-phone-alt me-2"></i> Call For Drone Assistance
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="section-title">
                <h1>About Our Mission</h1>
                <p>Flooding, wildfires, and drought are interconnected challenges impacting communities and ecosystems. Our drone technology provides rapid response and monitoring to help mitigate these disasters.</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3" style="font-size: 3rem; color: var(--primary);">
                            <i class="fas fa-house-flood-water"></i>
                        </div>
                        <h3>Flood Response</h3>
                        <p>Rapid assessment and delivery of emergency supplies to flood-affected areas using our specialized drone fleet.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3" style="font-size: 3rem; color: var(--danger);">
                            <i class="fas fa-fire"></i>
                        </div>
                        <h3>Wildfire Monitoring</h3>
                        <p>Real-time thermal imaging and fire spread analysis to assist firefighting efforts and evacuation planning.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center p-4">
                        <div class="mb-3" style="font-size: 3rem; color: var(--accent);">
                            <i class="fas fa-sun"></i>
                        </div>
                        <h3>Drought Analysis</h3>
                        <p>Advanced sensors to monitor soil moisture and vegetation health in drought-affected regions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Posts Section -->
    <section class="posts-section">
        <div class="container">
            <div class="section-title">
                <h1>Latest Disaster Insights</h1>
                <p>Stay informed about the latest developments in disaster management and our response efforts.</p>
            </div>
            <div class="row">
                <!-- Post 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="post-card">
                        <div class="post-img">
                            <img src="images/post1.jpg" alt="Flood Impact">
                        </div>
                        <div class="post-content">
                            <h2>Rising Waters: The Unseen Impact of Flooding</h2>
                            <p>Flooding causes profound, often hidden damage to communities. Displacement disrupts education and livelihoods, while local businesses face economic losses.</p>
                            <a href="faq.php" class="read-more">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Post 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="post-card">
                        <div class="post-img">
                            <img src="images/post2.jpg" alt="Wildfires">
                        </div>
                        <div class="post-content">
                            <h2>Blazing Trails: The Rise of Wildfires</h2>
                            <p>Wildfires are increasingly threatening ecosystems, fueled by climate change and drought. They destroy habitats and release stored carbon.</p>
                            <a href="faq.php" class="read-more">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Post 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="post-card">
                        <div class="post-img">
                            <img src="images/post3.jpg" alt="Drought">
                        </div>
                        <div class="post-content">
                            <h2>Drought: Threat to Agriculture</h2>
                            <p>Drought poses a critical threat to agriculture and wildlife, depleting water supplies and hindering crop growth. Livestock suffer from lack of forage.</p>
                            <a href="faq.php" class="read-more">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <!-- Footer -->
     <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>About Cloud Drone</h5>
                    <p>This project is designed to help people affected by climate change disasters. We focus on floods, wildfires, and droughts using advanced drone technology.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="newindex.php">Home</a></li>
                        <li><a href="call for drone.php">Call For Drone</a></li>
                        <li><a href="newweather.html">Weather Forecast</a></li>
                        <li><a href="floodforcast.html">Flood Forecast</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Resources</h5>
                    <ul class="footer-links">
                        <li><a href="donation.html">Support Our Cause</a></li>
                        <li><a href="contact.php">Emergency Contacts</a></li>
                        <li><a href="Volunteer.php">Volunteer Opportunities</a></li>
                        <li><a href="faq.php">Frequently Asked Questions</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Contact Us</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Dhaka, Bangladesh</li>
                        <li><i class="fas fa-envelope me-2"></i> 2125051062@uits.edu.bd</li>
                        <li><i class="fas fa-phone me-2"></i> +8801977-200151</li>
                        <li><i class="fas fa-print me-2"></i> +8801843-860597</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p class="mb-0">&copy; 2025 Cloud Drone. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
      // Navbar scroll effect
      $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
          $('.site-navbar').addClass('scrolled');
        } else {
          $('.site-navbar').removeClass('scrolled');
        }
      });
      
      // Mobile menu toggle
      $('.js-menu-toggle').click(function(e) {
        e.preventDefault();
        $('.site-mobile-menu').toggleClass('active');
        $('.mobile-menu-overlay').toggleClass('active');
        $('body').toggleClass('menu-open');
      });
      
      // Close mobile menu
      $('.site-mobile-menu-close, .mobile-menu-overlay').click(function() {
        $('.site-mobile-menu').removeClass('active');
        $('.mobile-menu-overlay').removeClass('active');
        $('body').removeClass('menu-open');
      });
      
      // Mobile dropdown toggle
      $('.site-mobile-menu .has-children > a').click(function(e) {
        e.preventDefault();
        var dropdown = $(this).siblings('.dropdown');
        var icon = $(this).find('i');
        
        dropdown.slideToggle();
        icon.toggleClass('fa-chevron-down fa-chevron-up');
        
        // Close other open dropdowns
        $(this).parent().siblings('.has-children').find('.dropdown').slideUp();
        $(this).parent().siblings('.has-children').find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
      });
      
      // Smooth scrolling for anchor links
      $('a[href*="#"]').not('[href="#"]').not('[href="#0"]').click(function(e) {
        if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && 
            location.hostname == this.hostname) {
          var target = $(this.hash);
          target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
          if (target.length) {
            $('html, body').animate({
              scrollTop: target.offset().top
            }, 500);
            return false;
          }
        }
      });
      
      // Initialize dropdown animations
      $('.has-children').hover(function() {
        $(this).find('.dropdown li').css('animation', 'fadeIn 0.3s ease forwards');
      });
    </script>
</body>
</html>