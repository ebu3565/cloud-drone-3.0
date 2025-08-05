<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Registration | Emergency Response Network</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --dark-light: #1b263b;
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #3f37c9;
            --accent: #4cc9f0;
            --success: #4ad66d;
            --warning: #f8961e;
            --danger: #C1121F;
            --light: #f8f9fa;
            --dark: #1b263b;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
            
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            padding-top: 80px;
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
         /* Footer */
         .footer {
            background: linear-gradient(135deg, var(--dark), var(--dark-light));
            color: white;
            padding: 80px 0 0;
            position: relative;
            overflow: hidden;
            margin-top: 4rem;
        }
        .footer .container {
    padding: 0 15px; 
}
        
        .footer:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--danger), var(--accent));
        }
        
        .footer h5 {
            font-weight: 600;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .footer h5:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background: var(--primary);
            bottom: 0;
            left: 0;
        }
        
        .footer-links li {
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }
        
        .footer-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .footer-links a:hover {
            color: white;
            transform: translateX(5px);
        }
        
        .footer-links i {
            width: 20px;
            text-align: center;
            margin-right: 8px;
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            color: white;
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 30px;
            margin-top: 50px;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .progress-tracker {
                margin-bottom: 40px;
            }
        }
        
        @media (max-width: 768px) {
            .faq-hero {
                padding: 80px 0;
            }
            
            .faq-hero h1 {
                font-size: 2.5rem;
            }
            
            .faq-hero p {
                font-size: 1.1rem;
            }
            
            .faq-category {
                padding: 20px;
            }
            
            .faq-category h2 {
                font-size: 1.8rem;
            }
            
            .emergency-cta {
                padding: 30px 20px;
            }
            
            .emergency-cta h3 {
                font-size: 1.6rem;
            }
        }
        
        @media (max-width: 576px) {
            .faq-hero h1 {
                font-size: 2rem;
            }
            
            .search-container input {
                padding: 12px 20px;
                font-size: 1rem;
            }
            
            .search-container button {
                padding: 8px 15px;
            }
        }


        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .page-header p {
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto;
        }

        /* Registration Form */
        .registration-section {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .form-container, .info-container {
            flex: 1;
            min-width: 300px;
        }

        .form-card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .form-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .form-title {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--secondary);
            position: relative;
        }

        .form-title:after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: var(--primary);
            margin: 0.5rem auto 0;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--secondary);
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid var(--light-gray);
            border-radius: var(--radius-sm);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .radio-group, .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .radio-option, .checkbox-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .radio-option input, .checkbox-option input {
            width: auto;
        }

        .gender-icon {
            font-size: 1.2rem;
        }

        .male-icon {
            color: var(--primary);
        }

        .female-icon {
            color: #ff44aa;
        }

        .other-icon {
            color: var(--accent);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.9rem 2rem;
            border-radius: var(--radius-sm);
            font-weight: 600;
            text-align: center;
            white-space: nowrap;
            transition: var(--transition);
            cursor: pointer;
            border: none;
            outline: none;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            width: 100%;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }

        .btn i {
            margin-right: 0.5rem;
        }

        /* Info Card */
        .info-card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .info-card h2 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .info-card ul {
            list-style: none;
            margin-bottom: 2rem;
        }

        .info-card li {
            margin-bottom: 1rem;
            position: relative;
            padding-left: 2rem;
        }

        .info-card li:before {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--success);
        }

        .process-steps {
            margin-top: 2rem;
        }

        .process-step {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px dashed var(--light-gray);
        }

        .step-number {
            background: var(--primary);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-weight: bold;
        }

        /* Volunteers Section */
        .volunteers-section {
            margin-top: 4rem;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: var(--primary);
            margin: 1rem auto 0;
            border-radius: 2px;
        }

        .volunteer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .volunteer-card {
            background: white;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            transition: var(--transition);
        }

        .volunteer-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .volunteer-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 1.5rem;
            text-align: center;
            color: white;
        }

        .volunteer-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            margin: 0 auto 1rem;
            display: block;
        }

        .volunteer-name {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .volunteer-role {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .volunteer-body {
            padding: 1.5rem;
        }

        .volunteer-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .availability {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .available {
            background: rgba(74, 214, 109, 0.2);
            color: var(--success);
        }

        .unavailable {
            background: rgba(255, 68, 68, 0.2);
            color: var(--danger);
        }

        .volunteer-skills {
            margin: 1.5rem 0;
        }

        .skills-title {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }

        .skills-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .skill-tag {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .volunteer-bio {
            font-size: 0.9rem;
            color: var(--gray);
            margin-top: 1rem;
        }

        /* Form Validation */
        .error-message {
            color: var(--danger);
            font-size: 0.8rem;
            margin-top: 0.3rem;
            display: none;
        }

        .form-control.error {
            border-color: var(--danger);
        }

        .form-control.success {
            border-color: var(--success);
        }

        /* Success Message */
        .success-message {
            display: none;
            background: rgba(74, 214, 109, 0.2);
            border-left: 4px solid var(--success);
            padding: 1.5rem;
            border-radius: var(--radius-sm);
            margin-bottom: 2rem;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem;
            }
            
            .form-card, .info-card {
                padding: 1.5rem;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
        }

        @media (max-width: 576px) {
            .radio-group, .checkbox-group {
                flex-direction: column;
                gap: 0.5rem;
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

    <div class="container">
        <!-- Page Header -->
        <header class="page-header">
            <h1>Join Our Volunteer Network</h1>
            <p>Become part of our emergency response team and help save lives during disasters. Your skills and time can make a difference in your community.</p>
        </header>

        <!-- Registration Section -->
        <section class="registration-section">
            <!-- Registration Form -->
            <div class="form-container">
                <div class="form-card">
                    <h2 class="form-title">Volunteer Registration</h2>
                    
                    <!-- Success Message (hidden by default) -->
                    <div class="success-message" id="successMessage">
                        <h3><i class="fas fa-check-circle"></i> Thank you for registering!</h3>
                        <p>Your application has been received. Our team will review your information and contact you within 3-5 business days for the next steps.</p>
                    </div>
                    
                    <form id="volunteerForm">
                        <!-- Personal Information -->
                        <div class="form-group">
                            <label for="fullName" class="form-label">Full Name</label>
                            <input type="text" id="fullName" class="form-control" required>
                            <div class="error-message" id="nameError">Please enter your full name</div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Gender</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="male" required>
                                    <i class="fas fa-male male-icon"></i> Male
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="female">
                                    <i class="fas fa-female female-icon"></i> Female
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="other">
                                    <i class="fas fa-user other-icon"></i> Other
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" class="form-control" required>
                            <div class="error-message" id="emailError">Please enter a valid email address</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" class="form-control" required>
                            <div class="error-message" id="phoneError">Please enter a valid phone number</div>
                        </div>
                        
                        <!-- Skills and Availability -->
                        <div class="form-group">
                            <label class="form-label">Skills & Qualifications</label>
                            <div class="checkbox-group">
                                <label class="checkbox-option">
                                    <input type="checkbox" name="skills" value="First Aid"> First Aid Certified
                                </label>
                                <label class="checkbox-option">
                                    <input type="checkbox" name="skills" value="CPR"> CPR Certified
                                </label>
                                <label class="checkbox-option">
                                    <input type="checkbox" name="skills" value="Emergency Driving"> Emergency Driving
                                </label>
                                <label class="checkbox-option">
                                    <input type="checkbox" name="skills" value="Search & Rescue"> Search & Rescue
                                </label>
                                <label class="checkbox-option">
                                    <input type="checkbox" name="skills" value="Medical Professional"> Medical Professional
                                </label>
                                <label class="checkbox-option">
                                    <input type="checkbox" name="skills" value="Multilingual"> Multilingual
                                </label>
                            </div>
                            <div class="error-message" id="skillsError">Please select at least one skill</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="availability" class="form-label">Availability</label>
                            <select id="availability" class="form-control" required>
                                <option value="">Select your availability</option>
                                <option value="Full-time">Full-time (40+ hrs/week)</option>
                                <option value="Part-time">Part-time (20-39 hrs/week)</option>
                                <option value="Weekends">Weekends Only</option>
                                <option value="Emergency">Emergency Call Basis</option>
                                <option value="Seasonal">Seasonal Availability</option>
                            </select>
                            <div class="error-message" id="availabilityError">Please select your availability</div>
                        </div>
                        
                        <!-- Additional Information -->
                        <div class="form-group">
                            <label for="experience" class="form-label">Relevant Experience</label>
                            <textarea id="experience" class="form-control" placeholder="Describe any relevant experience or training you have"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="motivation" class="form-label">Motivation for Volunteering</label>
                            <textarea id="motivation" class="form-control" placeholder="Why do you want to volunteer with us?" required></textarea>
                            <div class="error-message" id="motivationError">Please tell us why you want to volunteer</div>
                        </div>
                        
                        <!-- Terms and Submit -->
                        <div class="form-group">
                            <label class="checkbox-option">
                                <input type="checkbox" id="terms" required>
                                I agree to the <a href="#" style="color: var(--primary);">Terms of Service</a> and <a href="#" style="color: var(--primary);">Privacy Policy</a>
                            </label>
                            <div class="error-message" id="termsError">You must agree to the terms</div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Submit Application
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Information Card -->
            <div class="info-container">
                <div class="info-card">
                    <h2>Why Volunteer With Us?</h2>
                    <ul>
                        <li>Make a real difference in emergency situations</li>
                        <li>Receive specialized training and certifications</li>
                        <li>Join a network of dedicated professionals</li>
                        <li>Gain valuable experience in disaster response</li>
                        <li>Be part of life-saving missions in your community</li>
                    </ul>
                    
                    <div class="process-steps">
                        <h3>Our Volunteer Process:</h3>
                        
                        <div class="process-step">
                            <div class="step-number">1</div>
                            <div>
                                <h4>Application</h4>
                                <p>Complete this registration form with your details</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">2</div>
                            <div>
                                <h4>Screening</h4>
                                <p>Our team will review your application</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">3</div>
                            <div>
                                <h4>Interview</h4>
                                <p>We'll schedule a brief interview to discuss your skills</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">4</div>
                            <div>
                                <h4>Training</h4>
                                <p>Complete required orientation and training</p>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">5</div>
                            <div>
                                <h4>Deployment</h4>
                                <p>Join our active volunteer network</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Current Volunteers Section -->
        <section class="volunteers-section">
            <h2 class="section-title">Our Volunteer Team</h2>
            <p style="text-align: center; margin-bottom: 2rem; max-width: 800px; margin-left: auto; margin-right: auto;">
                Meet some of our dedicated volunteers who are making a difference in emergency response across Bangladesh.
            </p>
            
            <div class="volunteer-grid" id="volunteerGrid">
                <!-- Approved volunteers will be displayed here -->
                <!-- Sample data - in a real app this would come from your database -->
                <div class="volunteer-card">
                    <div class="volunteer-header">
                        <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah Johnson" class="volunteer-avatar">
                        <h3 class="volunteer-name">Sarah Johnson</h3>
                        <p class="volunteer-role">Emergency Medical Technician</p>
                    </div>
                    <div class="volunteer-body">
                        <div class="volunteer-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Dhaka</span>
                            <span class="availability available">Available</span>
                        </div>
                        <div class="volunteer-skills">
                            <p class="skills-title">Skills & Certifications:</p>
                            <div class="skills-list">
                                <span class="skill-tag">First Aid</span>
                                <span class="skill-tag">CPR</span>
                                <span class="skill-tag">Triage</span>
                            </div>
                        </div>
                        <p class="volunteer-bio">5 years experience as EMT with specialization in disaster response.</p>
                    </div>
                </div>
                
                <div class="volunteer-card">
                    <div class="volunteer-header">
                        <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Michael Chen" class="volunteer-avatar">
                        <h3 class="volunteer-name">Michael Chen</h3>
                        <p class="volunteer-role">Rescue Driver</p>
                    </div>
                    <div class="volunteer-body">
                        <div class="volunteer-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Chittagong</span>
                            <span class="availability available">Available</span>
                        </div>
                        <div class="volunteer-skills">
                            <p class="skills-title">Skills & Certifications:</p>
                            <div class="skills-list">
                                <span class="skill-tag">Emergency Driving</span>
                                <span class="skill-tag">Mechanics</span>
                                <span class="skill-tag">Bengali</span>
                                <span class="skill-tag">English</span>
                            </div>
                        </div>
                        <p class="volunteer-bio">Professional driver with 10+ years experience in emergency response.</p>
                    </div>
                </div>
                
                <div class="volunteer-card">
                    <div class="volunteer-header">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Ayesha Rahman" class="volunteer-avatar">
                        <h3 class="volunteer-name">Ayesha Rahman</h3>
                        <p class="volunteer-role">Search & Rescue</p>
                    </div>
                    <div class="volunteer-body">
                        <div class="volunteer-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Sylhet</span>
                            <span class="availability unavailable">On Assignment</span>
                        </div>
                        <div class="volunteer-skills">
                            <p class="skills-title">Skills & Certifications:</p>
                            <div class="skills-list">
                                <span class="skill-tag">Wilderness Rescue</span>
                                <span class="skill-tag">Rope Systems</span>
                                <span class="skill-tag">First Aid</span>
                            </div>
                        </div>
                        <p class="volunteer-bio">Specialized in flood rescue operations with mountain rescue training.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
  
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
    </body>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('volunteerForm');
            const successMessage = document.getElementById('successMessage');
            
            // Form validation
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Reset error states
                document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none');
                document.querySelectorAll('.form-control').forEach(el => el.classList.remove('error'));
                
                let isValid = true;
                
                // Validate name
                const name = document.getElementById('fullName');
                if (!name.value.trim()) {
                    document.getElementById('nameError').style.display = 'block';
                    name.classList.add('error');
                    isValid = false;
                }
                
                // Validate email
                const email = document.getElementById('email');
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value)) {
                    document.getElementById('emailError').style.display = 'block';
                    email.classList.add('error');
                    isValid = false;
                }
                
                // Validate phone
                const phone = document.getElementById('phone');
                const phoneRegex = /^[0-9]{10,15}$/;
                if (!phoneRegex.test(phone.value)) {
                    document.getElementById('phoneError').style.display = 'block';
                    phone.classList.add('error');
                    isValid = false;
                }
                
                // Validate skills (at least one checked)
                const skills = document.querySelectorAll('input[name="skills"]:checked');
                if (skills.length === 0) {
                    document.getElementById('skillsError').style.display = 'block';
                    isValid = false;
                }
                
                // Validate availability
                const availability = document.getElementById('availability');
                if (!availability.value) {
                    document.getElementById('availabilityError').style.display = 'block';
                    availability.classList.add('error');
                    isValid = false;
                }
                
                // Validate motivation
                const motivation = document.getElementById('motivation');
                if (!motivation.value.trim()) {
                    document.getElementById('motivationError').style.display = 'block';
                    motivation.classList.add('error');
                    isValid = false;
                }
                
                // Validate terms
                const terms = document.getElementById('terms');
                if (!terms.checked) {
                    document.getElementById('termsError').style.display = 'block';
                    isValid = false;
                }
                
                if (isValid) {
                    // In a real application, you would send this data to your server
                    const formData = {
                        name: name.value.trim(),
                        gender: document.querySelector('input[name="gender"]:checked').value,
                        email: email.value,
                        phone: phone.value,
                        skills: Array.from(skills).map(skill => skill.value),
                        availability: availability.value,
                        experience: document.getElementById('experience').value.trim(),
                        motivation: motivation.value.trim(),
                        registrationDate: new Date().toISOString(),
                        status: 'pending' // New volunteers start as 'pending'
                    };
                    
                    // Here you would typically send the data to your backend
                    console.log('Form data to be submitted:', formData);
                    
                    // For demo purposes, we'll just show the success message
                    form.style.display = 'none';
                    successMessage.style.display = 'block';
                    
                    // In a real app, you would:
                    // 1. Send data to server via fetch/axios
                    // 2. On success, show success message
                    // 3. Possibly add the new volunteer to the admin dashboard
                }
            });
            
            // In a real application, you would fetch approved volunteers from your database
            // This is just a demo of how you might display them
            function fetchApprovedVolunteers() {
                // This would be an API call to your backend in a real app
                /*
                fetch('/api/volunteers?status=approved')
                    .then(response => response.json())
                    .then(data => {
                        const grid = document.getElementById('volunteerGrid');
                        grid.innerHTML = ''; // Clear existing
                        
                        data.forEach(volunteer => {
                            const card = createVolunteerCard(volunteer);
                            grid.appendChild(card);
                        });
                    });
                */
            }
            
            // Helper function to create volunteer cards
            function createVolunteerCard(volunteer) {
                const card = document.createElement('div');
                card.className = 'volunteer-card';
                
                // Determine availability class
                const availabilityClass = volunteer.available ? 'available' : 'unavailable';
                const availabilityText = volunteer.available ? 'Available' : 'On Assignment';
                
                // Create skills tags
                const skillsTags = volunteer.skills.map(skill => 
                    `<span class="skill-tag">${skill}</span>`
                ).join('');
                
                card.innerHTML = `
                    <div class="volunteer-header">
                        <img src="${volunteer.avatar || 'https://randomuser.me/api/portraits/lego/1.jpg'}" 
                             alt="${volunteer.name}" class="volunteer-avatar">
                        <h3 class="volunteer-name">${volunteer.name}</h3>
                        <p class="volunteer-role">${volunteer.role || 'Volunteer'}</p>
                    </div>
                    <div class="volunteer-body">
                        <div class="volunteer-meta">
                            <span><i class="fas fa-map-marker-alt"></i> ${volunteer.location || 'Bangladesh'}</span>
                            <span class="availability ${availabilityClass}">${availabilityText}</span>
                        </div>
                        <div class="volunteer-skills">
                            <p class="skills-title">Skills & Certifications:</p>
                            <div class="skills-list">
                                ${skillsTags}
                            </div>
                        </div>
                        <p class="volunteer-bio">${volunteer.bio || 'Dedicated volunteer helping with emergency response.'}</p>
                    </div>
                `;
                
                return card;
            }
            
            // Fetch volunteers when page loads
            fetchApprovedVolunteers();
        });

         // Navbar scroll effect - Reused from your existing code
      $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $('.site-navbar').addClass('scrolled');
            } else {
                $('.site-navbar').removeClass('scrolled');
            }
        });
        
        // Mobile menu toggle - Reused from your existing code
        $('.js-menu-toggle').click(function(e) {
            e.preventDefault();
            $('.site-mobile-menu').toggleClass('active');
            $('.mobile-menu-overlay').toggleClass('active');
            $('body').toggleClass('menu-open');
        });
        
        // Close mobile menu - Reused from your existing code
        $('.site-mobile-menu-close, .mobile-menu-overlay').click(function() {
            $('.site-mobile-menu').removeClass('active');
            $('.mobile-menu-overlay').removeClass('active');
            $('body').removeClass('menu-open');
        });
        
        // Mobile dropdown toggle - Enhanced version
        $('.site-mobile-menu .has-children > a').click(function(e) {
            e.preventDefault();
            var $this = $(this);
            var $parent = $this.parent();
            var $dropdown = $this.siblings('.dropdown');
            var $icon = $this.find('i');
            
            // Close other dropdowns first
            $('.site-mobile-menu .has-children').not($parent).removeClass('active');
            $('.site-mobile-menu .has-children').not($parent).find('.dropdown').slideUp();
            $('.site-mobile-menu .has-children').not($parent).find('i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            
            // Toggle current dropdown
            $parent.toggleClass('active');
            $dropdown.slideToggle();
            $icon.toggleClass('fa-chevron-down fa-chevron-up');
        });
        
        // Close mobile menu when clicking a link (except dropdown toggles)
        $('.site-mobile-menu .site-menu > li > a').not('.has-children > a').click(function() {
            $('.site-mobile-menu').removeClass('active');
            $('.mobile-menu-overlay').removeClass('active');
            $('body').removeClass('menu-open');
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
        
        // Initialize dropdown animations for desktop
        $('.has-children').hover(function() {
            if ($(window).width() > 991) {
                $(this).find('.dropdown li').css('animation', 'fadeIn 0.3s ease forwards');
            }
        });
    </script>

</html>