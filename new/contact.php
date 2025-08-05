<?php
session_start();

// Email sending functionality
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = strip_tags(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST['subject']));
    $message = strip_tags(trim($_POST['message']));
    
    // Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        // Recipient email (change to your email)
        $to = 'your-email@example.com';
        
        // Email headers
        $headers = "From: $name <$email>\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        // Email content
        $email_content = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #4361ee; color: white; padding: 10px; text-align: center; border-radius: 8px 8px 0 0; }
                    .content { padding: 20px; background-color: #f8f9fa; border-radius: 0 0 8px 8px; }
                    .footer { margin-top: 20px; font-size: 0.8em; color: #666; text-align: center; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>New Contact Form Submission</h2>
                    </div>
                    <div class='content'>
                        <p><strong>Name:</strong> $name</p>
                        <p><strong>Email:</strong> $email</p>
                        <p><strong>Subject:</strong> $subject</p>
                        <p><strong>Message:</strong></p>
                        <p>$message</p>
                    </div>
                    <div class='footer'>
                        <p>This email was sent from your website contact form.</p>
                    </div>
                </div>
            </body>
            </html>
        ";
        
        // Send email
        if (mail($to, $subject, $email_content, $headers)) {
            $success = 'Your message has been sent successfully!';
            // Clear form fields
            $_POST = array();
        } else {
            $error = 'There was a problem sending your message. Please try again later.';
        }
    }
}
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <title>Contact Us | Cloud Drone</title>
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: rgba(67, 97, 238, 0.1);
            --secondary: #3f37c9;
            --accent: #4cc9f0;
            --dark: #1b263b;
            --light: #f8f9fa;
            --danger: #f72585;
            --success: #4ad66d;
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
            color: #333;
            padding-top: 80px;
        }
        
        /* Enhanced Navbar Styles */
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
        
        .site-mobile-menu .site-menu li.active > a {
            color: var(--primary);
        }

        /* Contact Page Styles */
        .contact-hero {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.9), rgba(63, 55, 201, 0.9)), url('images/contact-bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 120px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .contact-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('images/drone-pattern.png') repeat;
            opacity: 0.1;
            pointer-events: none;
        }
        
        .contact-hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .contact-hero p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: 0 auto 2rem;
        }
        
        .contact-form {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin-top: -80px;
            position: relative;
            z-index: 1;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .contact-form:hover {
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }
        
        .form-control {
            height: 50px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            padding-left: 20px;
            margin-bottom: 20px;
            transition: var(--transition);
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-light);
        }
        
        textarea.form-control {
            height: auto;
            padding-top: 15px;
            min-height: 180px;
            resize: vertical;
        }
        
        .btn-contact {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-contact:hover {
            background: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(63, 55, 201, 0.4);
        }
        
        .btn-contact:active {
            transform: translateY(0);
        }
        
        .btn-contact::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }
        
        .btn-contact:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }
        
        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }
        
        .contact-info {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px 30px;
            height: 100%;
            transition: var(--transition);
            border: 1px solid rgba(0, 0, 0, 0.05);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .contact-info:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .contact-info i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
            transition: var(--transition);
        }
        
        .contact-info:hover i {
            transform: scale(1.1);
            color: var(--secondary);
        }
        
        .contact-info h3 {
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .contact-info p {
            margin-bottom: 5px;
            color: #555;
        }
        
        .contact-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s ease;
        }
        
        .contact-info:hover::before {
            transform: scaleX(1);
        }
        
        .alert {
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        /* Floating drone animation */
        .drone-animation {
            position: absolute;
            width: 80px;
            height: 80px;
            background: url('images/drone-icon.png') no-repeat center center;
            background-size: contain;
            animation: floatDrone 15s linear infinite;
            opacity: 0.8;
            z-index: 0;
        }
        
        @keyframes floatDrone {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }
            25% {
                transform: translate(50px, -30px) rotate(5deg);
            }
            50% {
                transform: translate(100px, 0) rotate(0deg);
            }
            75% {
                transform: translate(50px, 30px) rotate(-5deg);
            }
            100% {
                transform: translate(0, 0) rotate(0deg);
            }
        }
        
        /* Interactive map */
        .interactive-map {
            height: 300px;
            background: #e9ecef;
            border-radius: 15px;
            margin-top: 30px;
            overflow: hidden;
            position: relative;
            border: 1px solid #dee2e6;
        }
        
        .map-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(67, 97, 238, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            transition: var(--transition);
        }
        
        .map-overlay:hover {
            background: rgba(67, 97, 238, 0.05);
        }
        
        .map-overlay i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        /* Footer styles */
        .footer {
            background: linear-gradient(135deg, var(--dark), #0d1b2a);
            color: white;
            padding: 3rem 1rem;
            text-align: center;
            margin-top: 5rem;
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('images/drone-pattern-light.png') repeat;
            opacity: 0.05;
            pointer-events: none;
        }
        
        .footer p {
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin: 2rem 0;
            position: relative;
            z-index: 1;
        }
        
        .social-links a {
            color: white;
            font-size: 1.5rem;
            transition: var(--transition);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .social-links a:hover {
            color: white;
            background: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: var(--transition);
            opacity: 0;
            visibility: hidden;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
            z-index: 999;
        }
        
        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            background: var(--secondary);
            transform: translateY(-5px);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .contact-hero {
                padding: 80px 0;
            }
            
            .contact-hero h1 {
                font-size: 2.5rem;
            }
            
            .contact-form {
                margin-top: -40px;
                padding: 30px;
            }
            
            .contact-info {
                margin-bottom: 30px;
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
            
            .cta-buttons {
                display: none;
            }
        }
        
        /* No scroll when menu is open */
        body.menu-open {
            overflow: hidden;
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
    <section class="contact-hero">
        <div class="container position-relative">
            <h1 class="display-4 mb-3 animate__animated animate__fadeInDown">Get In Touch</h1>
            <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Our team is ready to assist you with any questions about our emergency drone services.</p>
            
            <!-- Floating drone animations -->
            <div class="drone-animation" style="top: 20%; left: 10%;"></div>
            <div class="drone-animation" style="top: 60%; left: 80%; animation-delay: 2s;"></div>
            <div class="drone-animation" style="top: 30%; left: 70%; animation-delay: 4s; animation-duration: 20s;"></div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form animate__animated animate__fadeIn">
                        <?php if ($success): ?>
                            <div class="alert alert-success animate__animated animate__bounceIn">
                                <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                            </div>
                        <?php elseif ($error): ?>
                            <div class="alert alert-danger animate__animated animate__shakeX">
                                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <h2 class="mb-4">Send us a message</h2>
                        <form action="contact.php" method="POST" id="contactForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="name" placeholder="Your Name" required
                                            value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                                        <small class="form-text text-muted">How should we address you?</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input type="email" class="form-control" name="email" placeholder="Your Email" required
                                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                        <small class="form-text text-muted">We'll never share your email.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" name="subject" placeholder="Subject" required
                                    value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                                <small class="form-text text-muted">What's this about?</small>
                            </div>
                            <div class="form-group">
                                <textarea class="form-control" name="message" placeholder="Your Message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                                <small class="form-text text-muted">Tell us how we can help.</small>
                            </div>
                            <button type="submit" class="btn btn-contact mt-3">
                                <i class="fas fa-paper-plane me-2"></i> Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5 animate__animated animate__fadeIn animate__delay-1s">
                <div class="col-md-4 mb-4">
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>Our Location</h3>
                        <p>123 Drone Street</p>
                        <p>Dhaka 1212, Bangladesh</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="contact-info">
                        <i class="fas fa-phone-alt"></i>
                        <h3>Call Us</h3>
                        <p>+880 1977-200151</p>
                        <p>+880 1843-860597</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <h3>Email Us</h3>
                        <p>2125051062@uits.edu.bd</p>
                        <p>support@clouddrone.com</p>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5 animate__animated animate__fadeIn animate__delay-1s">
                <div class="col-12">
                    <h2 class="text-center mb-4">Find Us On Map</h2>
                    <div class="interactive-map">
                        <div class="map-overlay">
                            <i class="fas fa-map-marked-alt"></i>
                            <p>Click to view interactive map</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>© 2025 Cloud Drone. All rights reserved.</p>
            <p>Supporting communities through technology and innovation</p>
            <div class="social-links">
                <a href="#" class="animate__animated animate__fadeIn animate__delay-1s"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="animate__animated animate__fadeIn animate__delay-2s"><i class="fab fa-twitter"></i></a>
                <a href="#" class="animate__animated animate__fadeIn animate__delay-3s"><i class="fab fa-instagram"></i></a>
                <a href="#" class="animate__animated animate__fadeIn animate__delay-4s"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="animate__animated animate__fadeIn animate__delay-5s"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </footer>
    
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>
<script>
    // Navbar scroll effect
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.site-navbar').addClass('scrolled');
        } else {
            $('.site-navbar').removeClass('scrolled');
        }
        
        // Back to top button
        if ($(this).scrollTop() > 300) {
            $('#backToTop').addClass('active');
        } else {
            $('#backToTop').removeClass('active');
        }
    });

    // Mobile menu functionality
    $(document).ready(function() {
        // Toggle mobile menu
        $('.js-menu-toggle').click(function(e) {
            e.preventDefault();
            toggleMobileMenu();
        });
        
        // Close mobile menu when X button is clicked
        $('.site-mobile-menu-close').click(function(e) {
            e.preventDefault();
            closeMobileMenu();
        });
        
        // Close mobile menu when overlay is clicked
        $('.mobile-menu-overlay').click(function() {
            closeMobileMenu();
        });
        
        // Toggle dropdown menus in mobile view
        $('.site-mobile-menu .has-children > a').click(function(e) {
            e.preventDefault();
            $(this).parent().toggleClass('active');
            $(this).find('i').toggleClass('fa-chevron-down fa-chevron-up');
            $(this).next('.dropdown').slideToggle(300);
        });
        
        // Back to top button
        $('#backToTop').click(function() {
            $('html, body').animate({ scrollTop: 0 }, 'smooth');
            return false;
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
        
        // Form submission animation
        $('#contactForm').submit(function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                $(this).addClass('was-validated');
                
                // Add shake animation to invalid fields
                $(':invalid', this).each(function() {
                    $(this).addClass('animate__animated animate__shakeX');
                    setTimeout(() => {
                        $(this).removeClass('animate__animated animate__shakeX');
                    }, 1000);
                });
            } else {
                // Add loading animation
                $('button[type="submit"]').html('<i class="fas fa-spinner fa-spin me-2"></i> Sending...');
            }
        });
        
        // Interactive map click
        $('.map-overlay').click(function() {
            // In a real implementation, this would load a map (Google Maps, Leaflet, etc.)
            $(this).html('<i class="fas fa-spinner fa-spin"></i> Loading map...');
            setTimeout(() => {
                $(this).html('<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.105693258616!2d90.3849743154316!3d23.78086879322696!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8a426199b0d%3A0x6a2c655d06c88ec9!2sDhaka!5e0!3m2!1sen!2sbd!4v1620000000000!5m2!1sen!2sbd" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>');
            }, 1500);
        });
        
        // Animate elements on scroll
        function animateOnScroll() {
            $('.animate-on-scroll').each(function() {
                var position = $(this).offset().top;
                var scroll = $(window).scrollTop();
                var windowHeight = $(window).height();
                
                if (scroll + windowHeight > position) {
                    var animation = $(this).data('animation');
                    $(this).addClass('animate__animated ' + animation);
                }
            });
        }
        
        // Run once on page load
        animateOnScroll();
        
        // Run on scroll
        $(window).scroll(function() {
            animateOnScroll();
        });
        
        // Add hover effect to contact info boxes
        $('.contact-info').hover(
            function() {
                $(this).find('i').css('transform', 'scale(1.1)');
            },
            function() {
                $(this).find('i').css('transform', 'scale(1)');
            }
        );
        
        // Add drone animation on hover
        $('.drone-animation').hover(
            function() {
                $(this).css('animation-play-state', 'paused');
            },
            function() {
                $(this).css('animation-play-state', 'running');
            }
        );
    });

    // Mobile menu functions
    function toggleMobileMenu() {
        $('.site-mobile-menu').toggleClass('active');
        $('.mobile-menu-overlay').toggleClass('active');
        $('body').toggleClass('menu-open');
    }

    function closeMobileMenu() {
        $('.site-mobile-menu').removeClass('active');
        $('.mobile-menu-overlay').removeClass('active');
        $('body').removeClass('menu-open');
    }
    </script>
</body>
</html>