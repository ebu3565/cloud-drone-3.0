<?php 
session_start(); // THIS MUST BE AT THE VERY TOP OF THE FILE
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Cloud Drone Response | Bangladesh</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #C1121F;
            --primary: #4361ee;
            --primary-light: #6b85f1;
            --secondary: #3f37c9;
            --accent: #4cc9f0;
            --dark: #1b263b;
            --dark-light: #2c3d5a;
            --light: #f8f9fa;
            --danger: #C1121F;
            --danger-light: #f958a4;
            --success: #4ad66d;
            --warning: #f8961e;
            
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
            --shadow-xl: 0 20px 50px rgba(0,0,0,0.2);
            
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: var(--light);
            overflow-x: hidden;
        }

        h1, h2, h3, h4 {
            font-weight: 600;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        p {
            margin-bottom: 1rem;
            color: var(--gray);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .section {
            padding: 5rem 0;
            position: relative;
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

        /* Emergency Alert Bar */
        .emergency-alert {
            background: linear-gradient(90deg, var(--danger), var(--primary));
            color: white;
            padding: 0.75rem;
            text-align: center;
            font-weight: 500;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.8; }
            100% { opacity: 1; }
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


        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1586348943529-beaae6c28db9') center/cover no-repeat;
            height: 100vh;
            min-height: 700px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(29, 53, 87, 0.9) 0%, rgba(69, 123, 157, 0.8) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            padding: 0 1.5rem;
            animation: fadeInUp 1s ease;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            color: rgba(255,255,255,0.9);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Emergency Button */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 2rem;
            border-radius: 50px;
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
            box-shadow: 0 10px 20px rgba(230, 57, 70, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(230, 57, 70, 0.4);
        }

        .btn-lg {
            padding: 1rem 3rem;
            font-size: 1.1rem;
        }

        .btn i {
            margin-right: 0.5rem;
            font-size: 1.1em;
        }

        /* Emergency Form */
        .request-container {
            max-width: 1000px;
            margin: -80px auto 3rem;
            padding: 0 1.5rem;
            position: relative;
            z-index: 10;
        }

        .request-box {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .request-box:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .form-title {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--secondary);
        }

        .service-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .service-card {
            background: white;
            border-radius: var(--radius-md);
            padding: 2rem 1.5rem;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid var(--light-gray);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--accent);
        }

        .service-card.selected {
            border-color: var(--primary);
            background: rgba(230, 57, 70, 0.05);
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .service-card.selected:after {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            top: 10px;
            right: 10px;
            color: var(--success);
            font-size: 1.2rem;
        }

        .service-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            transition: var(--transition);
        }

        .service-card:hover .service-icon {
            transform: scale(1.1);
        }

        .water-service { color: var(--accent); }
        .oxygen-service { color: var(--success); }
        .fire-service { color: var(--primary); }

        .service-details {
            margin-top: 1rem;
            display: none;
        }

        .service-card.selected .service-details {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .service-details ul {
            text-align: left;
            margin-top: 1rem;
            padding-left: 1.5rem;
        }

        .service-details li {
            position: relative;
            margin-bottom: 0.5rem;
            color: var(--gray);
            font-size: 0.9rem;
        }

        .service-details li:before {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: -1.5rem;
            color: var(--success);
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
            padding: 0.75rem 1rem;
            border: 2px solid var(--light-gray);
            border-radius: var(--radius-sm);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(69, 123, 157, 0.2);
        }

        .submit-btn {
            width: 100%;
            margin-top: 1rem;
            padding: 1rem;
            font-size: 1.1rem;
            background: var(--danger);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .submit-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(230, 57, 70, 0.3);
        }

        /* Features Section */
        .features {
            background: white;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: var(--light);
            border-radius: var(--radius-md);
            padding: 2rem;
            text-align: center;
            transition: var(--transition);
            border: 1px solid var(--light-gray);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: var(--accent);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--accent);
        }

        .feature-card h3 {
            color: var(--secondary);
            margin-bottom: 1rem;
        }

        /* Stats Section */
        .stats {
            background: linear-gradient(135deg, var(--secondary), var(--dark));
            color: white;
            position: relative;
            overflow: hidden;
        }

        .stats:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://www.transparenttextures.com/patterns/dark-geometric.png');
            opacity: 0.1;
            z-index: 1;
        }

        .stats-content {
            position: relative;
            z-index: 2;
        }

        .stats-title {
            color: white;
        }

        .stats-title:after {
            background: var(--primary);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-md);
            padding: 2rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .stat-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--primary);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: white;
            font-family: 'Poppins', sans-serif;
        }

        .stat-number:after {
            content: '+';
            display: inline;
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        /* Services Section */
        .services {
            background: var(--light);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .service-item {
            background: white;
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .service-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .service-img {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .service-content {
            padding: 1.5rem;
        }

        .service-content h3 {
            color: var(--secondary);
            margin-bottom: 0.75rem;
        }

        .service-content p {
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .service-features {
            margin-bottom: 1.5rem;
        }

        .service-features li {
            position: relative;
            padding-left: 1.75rem;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .service-features li:before {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--success);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--accent);
            color: var(--accent);
        }

        .btn-outline:hover {
            background: var(--accent);
            color: white;
        }

        /* Partnership Section */
        .partnership {
            background: white;
        }

        .partners-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .partner-card {
            background: white;
            border-radius: var(--radius-md);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid var(--light-gray);
            text-align: center;
        }

        .partner-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .partner-logo {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .partner-logo img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        .partner-name {
            font-weight: 600;
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }

        .partner-desc {
            font-size: 0.9rem;
            color: var(--gray);
        }

        /* Testimonials */
        .testimonials {
            background: var(--light);
        }

        .testimonials-slider {
            display: flex;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            gap: 2rem;
            padding: 1rem 0;
            scrollbar-width: none; /* Firefox */
        }

        .testimonials-slider::-webkit-scrollbar {
            display: none; /* Chrome/Safari */
        }

        .testimonial-card {
            min-width: 300px;
            scroll-snap-align: start;
            background: white;
            border-radius: var(--radius-md);
            padding: 2rem;
            box-shadow: var(--shadow-sm);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .testimonial-text:before,
        .testimonial-text:after {
            content: '"';
            font-size: 3rem;
            color: var(--accent);
            opacity: 0.3;
            position: absolute;
        }

        .testimonial-text:before {
            top: -1rem;
            left: -1rem;
        }

        .testimonial-text:after {
            bottom: -2rem;
            right: -1rem;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .author-info h4 {
            margin-bottom: 0.25rem;
            font-size: 1rem;
        }

        .author-info p {
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 0;
        }


        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .section {
                padding: 4rem 0;
            }
        }

        @media (max-width: 768px) {
            .hero {
                min-height: 600px;
            }
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .request-container {
                margin: -40px auto 2rem;
            }
            
            .request-box {
                padding: 1.5rem;
            }
            
            .section-title {
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .btn-lg {
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
            }
            
            .service-options {
                grid-template-columns: 1fr;
            }
            
            .features-grid,
            .stats-grid,
            .services-grid,
            .partners-grid {
                grid-template-columns: 1fr;
            }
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
    <section class="hero">
        <div class="hero-content">
            <h1>Emergency Cloud Drone Fire Response</h1>
            <p>Rapid aerial assistance for fire emergencies across Bangladesh with our advanced drone technology</p>
            <button class="btn btn-danger btn-lg" onclick="triggerEmergency()">
                <i class="fas fa-bell"></i> Request Immediate Help
            </button>
        </div>
    </section>

    <!-- Emergency Request Form -->
    <div class="request-container">
        <div class="request-box">
            <h2 class="form-title">Emergency Service Request</h2>
            <form id="emergencyForm">
                <div class="service-options">
                    <!-- Water Service -->
                    <div class="service-card" data-service="water" onclick="selectService(this)">
                        <i class="fas fa-tint service-icon water-service"></i>
                        <h3>Water Emergency</h3>
                        <div class="service-details">
                            <p>Immediate water deployment for fire suppression</p>
                            <ul>
                                <li>High-pressure water cannons</li>
                                <li>5000L capacity</li>
                                <li>Thermal targeting</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Oxygen Service -->
                    <div class="service-card" data-service="oxygen" onclick="selectService(this)">
                        <i class="fas fa-lungs service-icon oxygen-service"></i>
                        <h3>Oxygen Supply</h3>
                        <div class="service-details">
                            <p>Emergency oxygen mask deployment</p>
                            <ul>
                                <li>Smart mask delivery</li>
                                <li>Air quality monitoring</li>
                                <li>30-minute oxygen supply</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Fire Prevention -->
                    <div class="service-card" data-service="fireball" onclick="selectService(this)">
                        <i class="fas fa-fire-extinguisher service-icon fire-service"></i>
                        <h3>Fire Prevention System</h3>
                        <div class="service-details">
                            <p>Advanced fire containment solution</p>
                            <ul>
                                <li>Fire-retardant foam</li>
                                <li>Explosion prevention</li>
                                <li>Heat-resistant coating</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="selectedService" name="service" required>
                
                <div class="form-group">
                    <label for="location" class="form-label">Emergency Location</label>
                    <input type="text" id="location" class="form-control" placeholder="Enter address or landmark" required>
                </div>
                
                <div class="form-group">
                    <label for="phone" class="form-label">Contact Number</label>
                    <input type="tel" id="phone" class="form-control" placeholder="Enter phone number" required>
                </div>
                
                <div class="form-group">
                    <label for="details" class="form-label">Emergency Details</label>
                    <textarea id="details" class="form-control" rows="3" placeholder="Describe the emergency situation"></textarea>
                </div>
                
                <button type="submit" class="submit-btn btn btn-danger">
                    <i class="fas fa-paper-plane"></i> Send Emergency Request
                </button>
            </form>
        </div>
    </div>

    <!-- Features Section -->
    <section class="section features">
        <div class="container">
            <h2 class="section-title">Why Choose Our Drone Response</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-clock feature-icon"></i>
                    <h3>5-Minute Response Time</h3>
                    <p>Automated drone deployment within 300 seconds of request across major cities in Bangladesh</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-fire-extinguisher feature-icon"></i>
                    <h3>Fire Suppression</h3>
                    <p>Specialized retardant delivery and thermal imaging for effective fire control</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-map-marked-alt feature-icon"></i>
                    <h3>Live Tracking</h3>
                    <p>Real-time incident mapping and progress monitoring for emergency services</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section stats">
        <div class="container">
            <h2 class="section-title stats-title">Our Impact in Bangladesh</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-fire stat-icon"></i>
                    <div class="stat-number" data-count="257">257</div>
                    <p class="stat-label">Fires Contained</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-life-ring stat-icon"></i>
                    <div class="stat-number" data-count="891">891</div>
                    <p class="stat-label">Lives Saved</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clock stat-icon"></i>
                    <div class="stat-number" data-count="4.3">4.3</div>
                    <p class="stat-label">Avg. Response Time (mins)</p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-city stat-icon"></i>
                    <div class="stat-number" data-count="12">12</div>
                    <p class="stat-label">Cities Covered</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section services">
        <div class="container">
            <h2 class="section-title">Our Emergency Drone Services</h2>
            <div class="services-grid">
                <!-- Fire Suppression -->
                <div class="service-item">
                    <div class="service-img" style="background-image: url('images/Firefighting-drone-smaller.jpg');"></div>
                    <div class="service-content">
                        <h3>Fire Suppression Drones</h3>
                        <p>Immediate aerial firefighting response with advanced retardant systems</p>
                        <ul class="service-features">
                            <li>Thermal imaging cameras</li>
                            <li>500L payload capacity</li>
                            <li>AI-powered targeting</li>
                            <li>Bangladesh Fire Service certified</li>
                        </ul>
                        <button class="btn btn-outline">Learn More</button>
                    </div>
                </div>

                <!-- Medical Delivery -->
                <div class="service-item">
                    <div class="service-img" style="background-image: url('images/drone-rescue.jpg');"></div>
                    <div class="service-content">
                        <h3>Emergency Medical Delivery</h3>
                        <p>Critical supplies delivery in disaster zones across Bangladesh</p>
                        <ul class="service-features">
                            <li>Defibrillator deployment</li>
                            <li>Blood/plasma transport</li>
                            <li>Temperature-controlled units</li>
                            <li>Approved by DGHS</li>
                        </ul>
                        <button class="btn btn-outline">Learn More</button>
                    </div>
                </div>

                <!-- Search & Rescue -->
                <div class="service-item">
                    <div class="service-img" style="background-image: url('images/image1.jpg');"></div>
                    <div class="service-content">
                        <h3>Search & Rescue Operations</h3>
                        <p>24/7 life detection and rescue support for Bangladesh's diverse terrain</p>
                        <ul class="service-features">
                            <li>Thermal imaging</li>
                            <li>Two-way communication</li>
                            <li>Payload drop system</li>
                            <li>Flood rescue certified</li>
                        </ul>
                        <button class="btn btn-outline">Learn More</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partnership Section -->
    <section class="section partnership">
        <div class="container">
            <h2 class="section-title">Our Trusted Partners in Bangladesh</h2>
            <div class="partners-grid">
                <div class="partner-card">
                    <div class="partner-logo">
                        <img src="images/Bangladesh_Fire_Service_and_Civil_Defence.png" alt="Bangladesh Fire Service">
                    </div>
                    <h3 class="partner-name">Bangladesh Fire Service</h3>
                    <p class="partner-desc">Official integration with national fire response network</p>
                </div>
                
                <div class="partner-card">
                    <div class="partner-logo">
                        <img src="images/Brack.png" alt="BRAC" style="padding: 10px;">
                    </div>
                    <h3 class="partner-name">BRAC Humanitarian</h3>
                    <p class="partner-desc">Community emergency response training programs</p>
                </div>
                
                <div class="partner-card">
                    <div class="partner-logo">
                        <img src="images/partner5.png" alt="DGHS">
                    </div>
                    <h3 class="partner-name">DGHS Bangladesh</h3>
                    <p class="partner-desc">Approved medical emergency response provider</p>
                </div>
                
                <div class="partner-card">
                    <div class="partner-logo">
                        <img src="images/partner1.png" alt="Ministry of Disaster Management">
                    </div>
                    <h3 class="partner-name">Ministry of Disaster Management</h3>
                    <p class="partner-desc">Certified disaster response technology partner</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section testimonials">
        <div class="container">
            <h2 class="section-title">What People Say About Us</h2>
            <div class="testimonials-slider">
                <div class="testimonial-card">
                    <p class="testimonial-text">During the Narayanganj factory fire, these drones were the first responders, saving dozens of lives before fire trucks could navigate the crowded streets.</p>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Mohammad Ali" class="author-avatar">
                        <div class="author-info">
                            <h4>Mohammad Ali</h4>
                            <p>Fire Safety Director, Narayanganj</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <p class="testimonial-text">As a physician in Dhaka, I've seen how these drones deliver critical medical supplies faster than ambulances during peak traffic hours.</p>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Dr. Fatima Begum" class="author-avatar">
                        <div class="author-info">
                            <h4>Dr. Fatima Begum</h4>
                            <p>Emergency Physician, Dhaka Medical College</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <p class="testimonial-text">Our rural community in Sylhet was cut off during floods last year. These drones were our only lifeline for emergency supplies.</p>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Abdul Karim" class="author-avatar">
                        <div class="author-info">
                            <h4>Abdul Karim</h4>
                            <p>Community Leader, Sylhet</p>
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
    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle (using jQuery for consistency)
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
            if ($(window).width() < 992) { // Only for mobile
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
            }
        });

        // Close mobile menu when clicking a link (except dropdown toggles)
        $('.site-mobile-menu .site-menu > li > a').not('.has-children > a').click(function() {
            if ($(window).width() < 992) {
                $('.site-mobile-menu').removeClass('active');
                $('.mobile-menu-overlay').removeClass('active');
                $('body').removeClass('menu-open');
            }
        });

        // Navbar scroll effect
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $('.site-navbar').addClass('scrolled');
            } else {
                $('.site-navbar').removeClass('scrolled');
            }
        });

        // Emergency Functions
        function triggerEmergency() {
            if(confirm("Initiate emergency call? Our team will contact you immediately!")) {
                window.location.href = 'tel:16228';
            }
        }

        // Form Handling
        let selectedService = null;

        function selectService(card) {
            // Remove previous selection
            document.querySelectorAll('.service-card').forEach(item => {
                item.classList.remove('selected');
            });

            // Set new selection
            card.classList.add('selected');
            selectedService = card.dataset.service;
            document.getElementById('selectedService').value = selectedService;
        }

        document.getElementById('emergencyForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!selectedService) {
                alert('Please select an emergency service!');
                return false;
            }
            
            // Validate other fields
            const location = document.getElementById('location').value;
            const phone = document.getElementById('phone').value;
            
            if (!location || !phone) {
                alert('Please fill in all required fields!');
                return false;
            }
            
            // Simulate form submission
            alert(`Emergency ${selectedService} request received! Our drones are deploying to ${location}. We will contact you at ${phone}.`);
            
            // Reset form
            this.reset();
            document.querySelectorAll('.service-card').forEach(item => {
                item.classList.remove('selected');
            });
            selectedService = null;
            
            return false;
        });

        // Animated counter for stats
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            const speed = 200;
            
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText;
                const increment = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animateCounters, 1);
                } else {
                    counter.innerText = target;
                }
            });
        }

        // Initialize counter animation when stats section is in view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const statsSection = document.querySelector('.stats');
        if (statsSection) {
            observer.observe(statsSection);
        }
    });
</script>
</body>
</html>