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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <title>FAQ | Cloud Drone - Disaster Response</title>
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #6b85f1;
            --secondary: #3f37c9;
            --accent: #4cc9f0;
            --dark: #1b263b;
            --dark-light: #2c3d5a;
            --light: #f8f9fa;
            --danger: #f72585;
            --danger-light: #f958a4;
            --success: #4ad66d;
            --warning: #f8961e;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
            color: #333;
            padding-top: 80px;
        }
        
        /* Navigation */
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
        
        /* FAQ Hero Section */
        .faq-hero {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.9), rgba(63, 55, 201, 0.9)), url('images/drone-hero-bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 120px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .faq-hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .faq-hero p {
            font-size: 1.35rem;
            max-width: 700px;
            margin: 0 auto 2.5rem;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }
        
        .search-container {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }
        
        .search-container input {
            width: 100%;
            padding: 15px 25px;
            border-radius: 50px;
            border: none;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .search-container button {
            position: absolute;
            right: 5px;
            top: 5px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .search-container button:hover {
            background: var(--secondary);
        }
        
        /* FAQ Content */
        .faq-section {
            padding: 80px 0;
            background: url('images/pattern-bg.png') repeat;
        }
        
        .faq-category {
            margin-bottom: 60px;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .faq-category:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        
        .faq-category h2 {
            font-size: 2.2rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .faq-category h2 i {
            margin-right: 15px;
            color: var(--primary);
            font-size: 1.8rem;
        }
        
        .faq-category h2:after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background: var(--primary);
            bottom: 0;
            left: 0;
        }
        
        .accordion-item {
            border: none;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .accordion-item:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .accordion-button {
            background-color: white;
            color: var(--dark);
            font-weight: 500;
            padding: 20px 25px;
            border: none;
            box-shadow: none;
            font-size: 1.1rem;
        }
        
        .accordion-button:not(.collapsed) {
            background-color: white;
            color: var(--primary);
            box-shadow: none;
        }
        
        .accordion-button:focus {
            box-shadow: none;
            border-color: transparent;
        }
        
        .accordion-button:after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%234361ee'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }
        
        .accordion-body {
            padding: 25px;
            background-color: #f9f9f9;
            border-left: 4px solid var(--primary);
        }
        
        /* Emergency CTA */
        .emergency-cta {
            background: linear-gradient(135deg, var(--danger), var(--danger-light));
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin: 60px 0;
            text-align: center;
            box-shadow: 0 10px 30px rgba(247, 37, 133, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .emergency-cta:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(247, 37, 133, 0.4);
        }
        
        .emergency-cta:before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
            animation: shine 3s infinite;
        }
        
        @keyframes shine {
            0% { transform: rotate(30deg) translate(-30%, -30%); }
            100% { transform: rotate(30deg) translate(30%, 30%); }
        }
        
        .emergency-cta h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            position: relative;
        }
        
        .emergency-cta .btn {
            background: white;
            color: var(--danger);
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .emergency-cta .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .emergency-cta .btn i {
            margin-right: 8px;
        }
        
        /* Floating Elements */
        .floating-element {
            position: absolute;
            opacity: 0.1;
            z-index: 0;
        }
        
        .floating-element-1 {
            top: 20%;
            left: 5%;
            animation: float 8s ease-in-out infinite;
        }
        
        .floating-element-2 {
            bottom: 15%;
            right: 5%;
            animation: float 10s ease-in-out infinite 2s;
        }
        
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
            100% { transform: translateY(0) rotate(0deg); }
        }
        
        /* Category Icons */
        .category-icon {
            width: 60px;
            height: 60px;
            background: var(--primary);
            color: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        /* FAQ Image Cards */
        .faq-image-card {
            height: 100%;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .faq-image-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .faq-image-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .faq-image-card:hover img {
            transform: scale(1.05);
        }
        
        .faq-image-card .overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
            padding: 20px;
        }
        
        .faq-image-card h3 {
            margin-bottom: 0;
            font-weight: 600;
        }
        
        /* Progress Tracker */
        .progress-tracker {
            position: -webkit-sticky;
            position: sticky;
            top: 120px;
        }
        
        .progress-tracker .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
        }
        
        .progress-tracker .card-header {
            background: var(--primary);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .progress-tracker .list-group-item {
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .progress-tracker .list-group-item i {
            margin-right: 10px;
            color: var(--primary);
            width: 20px;
            text-align: center;
        }
        
        .progress-tracker .list-group-item:hover, 
        .progress-tracker .list-group-item.active {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            padding-left: 25px;
        }
        
        /* Back to Top Button */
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
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
        }
        
        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            background: var(--secondary);
            transform: translateY(-3px);
        }
        
        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--dark), var(--dark-light));
            color: white;
            padding: 80px 0 0;
            position: relative;
            overflow: hidden;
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

    <!-- FAQ Hero Section -->
    <section class="faq-hero">
        <div class="container">
            <h1 class="animate__animated animate__fadeInDown">Frequently Asked Questions</h1>
            <p class="animate__animated animate__fadeIn animate__delay-1s">Find answers to common questions about our disaster response services, drone operations, and emergency procedures.</p>
<!--             
            <div class="search-container animate__animated animate__fadeIn animate__delay-2s">
                <input type="text" placeholder="Search FAQs..." id="faqSearch">
                <button type="button"><i class="fas fa-search"></i> Search</button>
            </div> -->
        </div>
        
        <!-- Floating elements for decoration -->
        <div class="floating-element floating-element-1">
            <img src="images/drone-icon.png" alt="Drone Icon" width="80">
        </div>
        <div class="floating-element floating-element-2">
            <img src="images/drone-icon.png" alt="Lifebuoy Icon" width="80">
        </div>
    </section>

    <!-- FAQ Content Section -->
    <section class="faq-section">
        <div class="container">
            <div class="row">
<!-- Progress Tracker (Left Side) -->
<div class="col-lg-3">
    <div class="progress-tracker">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-map-signs me-2"></i> FAQ Navigation
            </div>
            <div class="list-group list-group-flush">
                <a href="#general" class="list-group-item active" data-target="general">
                    <i class="fas fa-question-circle"></i> General Questions
                </a>
                <a href="#flood" class="list-group-item" data-target="flood">
                    <i class="fas fa-water"></i> Flood Response
                </a>
                <a href="#wildfire" class="list-group-item" data-target="wildfire">
                    <i class="fas fa-fire"></i> Wildfire Response
                </a>
                <a href="#technology" class="list-group-item" data-target="technology">
                <i class="fas fa-satellite-dish"></i> Drone Technology
                </a>
                <a href="#emergency" class="list-group-item" data-target="emergency">
                    <i class="fas fa-exclamation-triangle"></i> Emergency Procedures
                </a>
            </div>
        </div>
        
        <!-- FAQ Image Card -->
        <div class="faq-image-card mt-4 d-none d-lg-block">
            <img src="images/drone-rescue.jpg" alt="Drone Rescue Operation">
            <div class="overlay">
                <h3>Our Drones in Action</h3>
            </div>
        </div>
    </div>
</div>
                
                <!-- FAQ Content (Right Side) -->
                <div class="col-lg-9">
                    <!-- General Questions -->
                    <div class="faq-category animate__animated animate__fadeIn" id="general">
                        <div class="category-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <h2><i class="fas fa-question-circle me-3"></i> General Questions</h2>
                        <div class="accordion" id="generalAccordion">
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="generalHeading1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#generalCollapse1" aria-expanded="true" aria-controls="generalCollapse1">
                                        What is Cloud Drone's mission?
                                    </button>
                                </h3>
                                <div id="generalCollapse1" class="accordion-collapse collapse show" aria-labelledby="generalHeading1" data-bs-parent="#generalAccordion">
                                    <div class="accordion-body">
                                        <p>Cloud Drone is dedicated to providing rapid response and support during natural disasters using advanced drone technology. Our mission is to save lives, protect property, and assist communities affected by floods, wildfires, and other emergencies through aerial monitoring, assessment, and resource delivery.</p>
                                        <img src="images/drone-mission.jpg" alt="Drone Mission" class="img-fluid rounded mt-3">
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="generalHeading2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#generalCollapse2" aria-expanded="false" aria-controls="generalCollapse2">
                                        How can I request drone assistance?
                                    </button>
                                </h3>
                                <div id="generalCollapse2" class="accordion-collapse collapse" aria-labelledby="generalHeading2" data-bs-parent="#generalAccordion">
                                    <div class="accordion-body">
                                        <p>You can request drone assistance through our "Call for Drone" page, where you can select the type of emergency (flood or wildfire). For immediate life-threatening emergencies, please contact local emergency services first, then use our system for supplemental drone support.</p>
                                        <div class="alert alert-info mt-3">
                                            <i class="fas fa-info-circle me-2"></i> Our average response time is under 30 minutes in urban areas.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="generalHeading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#generalCollapse3" aria-expanded="false" aria-controls="generalCollapse3">
                                        What areas do you serve?
                                    </button>
                                </h3>
                                <div id="generalCollapse3" class="accordion-collapse collapse" aria-labelledby="generalHeading3" data-bs-parent="#generalAccordion">
                                    <div class="accordion-body">
                                        <p>We currently operate in major disaster-prone regions across the country, with plans to expand. Our service areas include:</p>
                                        <ul>
                                            <li>All major metropolitan areas</li>
                                            <li>Coastal regions prone to flooding</li>
                                            <li>Forest areas at risk of wildfires</li>
                                            <li>Designated disaster response zones</li>
                                        </ul>
                                        <p>Check our coverage map for specific locations we serve.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Flood Response Questions -->
                    <div class="faq-category animate__animated animate__fadeIn" id="flood">
                        <div class="category-icon">
                            <i class="fas fa-water"></i>
                        </div>
                        <h2><i class="fas fa-water me-3"></i> Flood Response</h2>
                        <div class="accordion" id="floodAccordion">
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="floodHeading1">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#floodCollapse1" aria-expanded="false" aria-controls="floodCollapse1">
                                        How do drones help during floods?
                                    </button>
                                </h3>
                                <div id="floodCollapse1" class="accordion-collapse collapse" aria-labelledby="floodHeading1" data-bs-parent="#floodAccordion">
                                    <div class="accordion-body">
                                        <p>Our drones provide critical support during floods by:</p>
                                        <ul>
                                            <li>Conducting aerial surveys to assess flood extent and damage</li>
                                            <li>Locating stranded individuals for rescue operations</li>
                                            <li>Delivering emergency supplies to inaccessible areas</li>
                                            <li>Monitoring water levels and flood progression in real-time</li>
                                            <li>Identifying infrastructure damage and potential hazards</li>
                                        </ul>
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <img src="images/flood-drone-1.jpg" alt="Flood Drone Survey" class="img-fluid rounded mb-2">
                                            </div>
                                            <div class="col-md-6">
                                                <img src="images/flood-drone-2.jpg" alt="Flood Drone Delivery" class="img-fluid rounded">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="floodHeading2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#floodCollapse2" aria-expanded="false" aria-controls="floodCollapse2">
                                        What payloads can your flood response drones carry?
                                    </button>
                                </h3>
                                <div id="floodCollapse2" class="accordion-collapse collapse" aria-labelledby="floodHeading2" data-bs-parent="#floodAccordion">
                                    <div class="accordion-body">
                                        <p>Our flood response drones can carry various payloads including:</p>
                                        <ul>
                                            <li>Emergency medical kits (up to 5kg)</li>
                                            <li>Life jackets and flotation devices</li>
                                            <li>Food and water packages</li>
                                            <li>Communication devices</li>
                                            <li>High-resolution cameras and thermal imaging sensors</li>
                                        </ul>
                                        <div class="alert alert-success mt-3">
                                            <i class="fas fa-check-circle me-2"></i> All our flood drones are waterproof and can operate in heavy rain conditions.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h3 class="accordion-header" id="floodHeading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#floodCollapse3" aria-expanded="false" aria-controls="floodCollapse3">
                                        How accurate are your flood predictions?
                                    </button>
                                </h3>
                                <div id="floodCollapse3" class="accordion-collapse collapse" aria-labelledby="floodHeading3" data-bs-parent="#floodAccordion">
                                    <div class="accordion-body">
                                        <p>Our flood prediction system combines drone data with satellite imagery and weather forecasts to provide highly accurate predictions:</p>
                                        <div class="progress mb-3">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 92%" aria-valuenow="92" aria-valuemin="0" aria-valuemax="100">92% Accuracy</div>
                                        </div>
                                        <p>Key factors in our prediction model:</p>
                                        <ul>
                                            <li>Real-time water level monitoring</li>
                                            <li>Terrain elevation data</li>
                                            <li>Rainfall intensity measurements</li>
                                            <li>Historical flood patterns</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                           
<!-- Wildfire Response Questions -->
<div class="faq-category animate__animated animate__fadeIn" id="wildfire">
    <div class="category-icon">
        <i class="fas fa-fire"></i>
    </div>
    <h2><i class="fas fa-fire me-3"></i> Wildfire Response</h2>
    <div class="accordion" id="wildfireAccordion">
        <div class="accordion-item">
            <h3 class="accordion-header" id="wildfireHeading1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#wildfireCollapse1" aria-expanded="false" aria-controls="wildfireCollapse1">
                    How do drones assist in wildfire situations?
                </button>
            </h3>
            <div id="wildfireCollapse1" class="accordion-collapse collapse" aria-labelledby="wildfireHeading1" data-bs-parent="#wildfireAccordion">
                <div class="accordion-body">
                    Our wildfire drones provide:
                    <ul>
                        <li>Real-time fire monitoring and progression tracking</li>
                        <li>Thermal imaging to detect hotspots through smoke</li>
                        <li>Assessment of firefighter access routes</li>
                        <li>Identification of structures and people at risk</li>
                        <li>Air quality monitoring in affected areas</li>
                        <li>Post-fire damage assessment</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h3 class="accordion-header" id="wildfireHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#wildfireCollapse2" aria-expanded="false" aria-controls="wildfireCollapse2">
                    Can your drones operate in smoky conditions?
                </button>
            </h3>
            <div id="wildfireCollapse2" class="accordion-collapse collapse" aria-labelledby="wildfireHeading2" data-bs-parent="#wildfireAccordion">
                <div class="accordion-body">
                    Yes, our wildfire response drones are equipped with:
                    <ul>
                        <li>Thermal imaging cameras that can see through smoke</li>
                        <li>Advanced obstacle avoidance systems</li>
                        <li>Special filters for optical cameras</li>
                        <li>Enhanced GPS systems for navigation in low-visibility conditions</li>
                    </ul>
                    However, extreme conditions may limit operations for safety reasons.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Emergency CTA Section -->
<div class="emergency-cta">
    <h3>Need Immediate Assistance?</h3>
    <p>If you're currently experiencing a flood or wildfire emergency, please request drone support immediately.</p>
    <a href="newcall for drone.html" class="btn btn-light btn-lg">
        <i class="fas fa-phone-alt me-2"></i> Call for Drone Assistance
    </a>
</div>

<!-- Drone Technology Questions -->
<div class="faq-category animate__animated animate__fadeIn" id="technology">
    <div class="category-icon">
    <i class="fas fa-satellite-dish"></i>
    </div>
    <h2><i class="fas fa-satellite-dish"></i> Drone Technology</h2>
    <div class="accordion" id="technologyAccordion">
        <div class="accordion-item">
            <h3 class="accordion-header" id="technologyHeading1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#technologyCollapse1" aria-expanded="false" aria-controls="technologyCollapse1">
                    What types of drones do you use?
                </button>
            </h3>
            <div id="technologyCollapse1" class="accordion-collapse collapse" aria-labelledby="technologyHeading1" data-bs-parent="#technologyAccordion">
                <div class="accordion-body">
                    We operate a fleet of specialized drones including:
                    <ul>
                        <li><strong>Multi-rotor drones</strong> for precise hovering and payload delivery</li>
                        <li><strong>Fixed-wing drones</strong> for long-range surveying</li>
                        <li><strong>Hybrid VTOL drones</strong> that combine vertical takeoff with efficient forward flight</li>
                        <li><strong>Heavy-lift drones</strong> capable of carrying significant payloads</li>
                        <li><strong>Water-resistant drones</strong> specifically designed for flood operations</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h3 class="accordion-header" id="technologyHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#technologyCollapse2" aria-expanded="false" aria-controls="technologyCollapse2">
                    How long can your drones stay airborne?
                </button>
            </h3>
            <div id="technologyCollapse2" class="accordion-collapse collapse" aria-labelledby="technologyHeading2" data-bs-parent="#technologyAccordion">
                <div class="accordion-body">
                    Flight times vary by drone type and mission requirements:
                    <ul>
                        <li>Standard multi-rotor drones: 25-40 minutes</li>
                        <li>Fixed-wing survey drones: up to 90 minutes</li>
                        <li>Hybrid VTOL drones: 60-75 minutes</li>
                        <li>Heavy-lift delivery drones: 15-25 minutes (depending on payload)</li>
                    </ul>
                    We maintain multiple batteries and rapid charging systems to ensure continuous operation during emergencies.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Emergency Procedures Questions -->
<div class="faq-category animate__animated animate__fadeIn" id="emergency">
    <div class="category-icon">
        <i class="fas fa-exclamation-triangle"></i>
    </div>
    <h2><i class="fas fa-exclamation-triangle me-3"></i> Emergency Procedures</h2>
    <div class="accordion" id="emergencyAccordion">
        <div class="accordion-item">
            <h3 class="accordion-header" id="emergencyHeading1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#emergencyCollapse1" aria-expanded="false" aria-controls="emergencyCollapse1">
                    What should I do if I see a disaster response drone?
                </button>
            </h3>
            <div id="emergencyCollapse1" class="accordion-collapse collapse" aria-labelledby="emergencyHeading1" data-bs-parent="#emergencyAccordion">
                <div class="accordion-body">
                    If you encounter one of our disaster response drones:
                    <ul>
                        <li>Do not attempt to interfere with or catch the drone</li>
                        <li>If the drone is delivering supplies, follow any instructions it provides</li>
                        <li>If you need help, wave your arms to get the operator's attention</li>
                        <li>Stay in a safe location while the drone completes its mission</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h3 class="accordion-header" id="emergencyHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#emergencyCollapse2" aria-expanded="false" aria-controls="emergencyCollapse2">
                    How can I prepare for drone-assisted rescue?
                </button>
            </h3>
            <div id="emergencyCollapse2" class="accordion-collapse collapse" aria-labelledby="emergencyHeading2" data-bs-parent="#emergencyAccordion">
                <div class="accordion-body">
                    To prepare for potential drone-assisted rescue:
                    <ul>
                        <li>Keep your phone charged to receive emergency communications</li>
                        <li>Have a flashlight or bright clothing to signal drones if needed</li>
                        <li>Know the emergency contact numbers for your area</li>
                        <li>Follow evacuation orders promptly</li>
                    </ul>
                </div>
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
    <script>
// FAQ Navigation
$(document).ready(function() {
    // Handle click on navigation items
    $('.progress-tracker .list-group-item').click(function(e) {
        e.preventDefault();
        
        // Remove active class from all items
        $('.progress-tracker .list-group-item').removeClass('active');
        
        // Add active class to clicked item
        $(this).addClass('active');
        
        // Get the target section
        var target = $(this).attr('data-target');
        var $targetSection = $('#' + target);
        
        // Scroll to the section
        $('html, body').animate({
            scrollTop: $targetSection.offset().top - 20
        }, 500);
    });
    
    // Update active nav item based on scroll position
    $(window).scroll(function() {
        var scrollPosition = $(window).scrollTop();
        
        $('.faq-category').each(function() {
            var currentSection = $(this);
            var sectionTop = currentSection.offset().top - 100;
            var sectionBottom = sectionTop + currentSection.outerHeight();
            var sectionId = currentSection.attr('id');
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
                $('.progress-tracker .list-group-item').removeClass('active');
                $('.progress-tracker .list-group-item[data-target="' + sectionId + '"]').addClass('active');
            }
        });
    });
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
</body>
</html>