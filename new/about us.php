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

        /* About Us Hero */
.about-hero {
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.9), rgba(63, 55, 201, 0.9)), url('images/drone-team-bg.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: white;
    padding: 150px 0 120px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.about-hero h1 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.about-hero p {
    font-size: 1.35rem;
    max-width: 700px;
    margin: 0 auto 2.5rem;
    text-shadow: 0 1px 2px rgba(0,0,0,0.2);
}

/* Mission Section */
.mission-section {
    padding: 100px 0;
    background-color: #f8f9fa;
}

.mission-content h2 {
    font-size: 2.2rem;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 15px;
    display: flex;
    align-items: center;
}

.mission-content h2:after {
    content: '';
    position: absolute;
    width: 80px;
    height: 4px;
    background: var(--primary);
    bottom: 0;
    left: 0;
}

.mission-content p {
    font-size: 1.1rem;
    line-height: 1.7;
    margin-bottom: 25px;
    color: #555;
}

.mission-stats {
    display: flex;
    gap: 30px;
    margin-top: 40px;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.9rem;
    color: #666;
    font-weight: 500;
}

.mission-image {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.mission-image img {
    width: 100%;
    height: auto;
    display: block;
}

.image-badge {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: white;
    padding: 10px 15px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.image-badge i {
    color: var(--primary);
    margin-right: 8px;
}

.image-badge span {
    font-weight: 500;
    font-size: 0.9rem;
}

/* Awards Section */
.awards-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    position: relative;
}

.awards-timeline {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.awards-timeline::after {
    content: '';
    position: absolute;
    width: 4px;
    background-color: var(--primary-light);
    top: 0;
    bottom: 0;
    left: 50%;
    margin-left: -2px;
    border-radius: 10px;
}

.award-item {
    padding: 10px 40px;
    position: relative;
    width: 50%;
    box-sizing: border-box;
}

.award-item::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    background-color: white;
    border: 4px solid var(--primary);
    border-radius: 50%;
    top: 30px;
    z-index: 1;
}

.award-item:nth-child(odd) {
    left: 0;
}

.award-item:nth-child(even) {
    left: 50%;
}

.award-item:nth-child(odd)::after {
    right: -12px;
}

.award-item:nth-child(even)::after {
    left: -12px;
}

.award-content {
    padding: 30px;
    background-color: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    position: relative;
    transition: all 0.3s ease;
}

.award-content:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.award-badge {
    position: absolute;
    top: -15px;
    right: 30px;
    background: white;
    padding: 8px 15px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    font-weight: 600;
}

.award-badge i {
    margin-right: 8px;
    font-size: 1.2rem;
}

.award-badge .gold {
    color: #FFD700;
}

.award-badge .silver {
    color: #C0C0C0;
}

.award-content h3 {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 10px;
    padding-right: 80px;
}

.award-date {
    position: absolute;
    top: 30px;
    color: var(--primary);
    font-weight: 600;
    font-size: 0.9rem;
}

.award-item:nth-child(odd) .award-date {
    right: -120px;
    text-align: right;
}

.award-item:nth-child(even) .award-date {
    left: -120px;
    text-align: left;
}

.award-image {
    margin: 20px 0;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.award-image img {
    width: 100%;
    height: auto;
    transition: transform 0.5s ease;
}

.award-content:hover .award-image img {
    transform: scale(1.03);
}

.award-content p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 0;
}

/* Responsive Timeline */
@media (max-width: 992px) {
    .awards-timeline::after {
        left: 31px;
    }
    
    .award-item {
        width: 100%;
        padding-left: 70px;
        padding-right: 25px;
    }
    
    .award-item:nth-child(even) {
        left: 0;
    }
    
    .award-item::after {
        left: 21px;
    }
    
    .award-item:nth-child(odd)::after,
    .award-item:nth-child(even)::after {
        left: 21px;
    }
    
    .award-item:nth-child(odd) .award-date,
    .award-item:nth-child(even) .award-date {
        position: relative;
        top: 0;
        left: 0;
        right: auto;
        text-align: left;
        margin: 5px 0 15px;
    }
    
    .award-content h3 {
        padding-right: 0;
    }
}

@media (max-width: 576px) {
    .award-content {
        padding: 20px;
    }
    
    .award-badge {
        right: 20px;
    }
}

/* Achievements Section */
.achievements-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.section-header {
    margin-bottom: 60px;
}

.section-header h2 {
    font-size: 2.2rem;
    font-weight: 600;
    color: var(--dark);
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.section-header p {
    font-size: 1.1rem;
    color: #666;
    max-width: 700px;
    margin: 0 auto;
}

.achievements-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.achievement-card {
    background: white;
    padding: 40px 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.achievement-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.achievement-icon {
    width: 80px;
    height: 80px;
    background: rgba(67, 97, 238, 0.1);
    color: var(--primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin: 0 auto 25px;
}

.achievement-card h3 {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 10px;
}

.achievement-card p {
    color: #666;
    font-size: 1rem;
    margin-bottom: 0;
}

/* Team Section */
.team-section {
    padding: 100px 0;
    background-color: white;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.team-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.team-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.team-image {
    position: relative;
    height: 300px;
    overflow: hidden;
}

.team-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.team-card:hover .team-image img {
    transform: scale(1.05);
}

.social-links {
    position: absolute;
    bottom: -50px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    background: rgba(67, 97, 238, 0.9);
    padding: 15px;
    transition: all 0.3s ease;
}

.team-card:hover .social-links {
    bottom: 0;
}

.social-links a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.2);
    color: white;
    border-radius: 50%;
    margin: 0 5px;
    transition: all 0.3s ease;
}

.social-links a:hover {
    background: white;
    color: var(--primary);
}

.team-info {
    padding: 25px;
    text-align: center;
}

.team-info h3 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 5px;
    color: var(--dark);
}

.team-info p {
    color: var(--primary);
    font-weight: 500;
    margin-bottom: 15px;
}

.expertise {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
}

.expertise span {
    background: rgba(67, 97, 238, 0.1);
    color: var(--primary);
    padding: 5px 10px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
}

/* Partners Section */
.partners-section {
    padding: 80px 0;
    background-color: #f8f9fa;
}

.partners-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap: 40px;
}

.partners-grid img {
    height: 60px;
    width: auto;
    opacity: 0.7;
    transition: all 0.3s ease;
    filter: grayscale(100%);
}

.partners-grid img:hover {
    opacity: 1;
    filter: grayscale(0%);
}

/* Responsive Adjustments */
@media (max-width: 992px) {
    .mission-stats {
        flex-direction: column;
        gap: 20px;
    }
    
    .team-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .about-hero {
        padding: 120px 0 80px;
    }
    
    .about-hero h1 {
        font-size: 2.5rem;
    }
    
    .about-hero p {
        font-size: 1.1rem;
    }
    
    .mission-content h2,
    .section-header h2 {
        font-size: 1.8rem;
    }
}

@media (max-width: 576px) {
    .team-grid {
        grid-template-columns: 1fr;
    }
    
    .achievements-grid {
        grid-template-columns: 1fr;
    }
    
    .about-hero h1 {
        font-size: 2rem;
    }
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

<!-- About Us Hero Section -->
<section class="about-hero">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">Our Story & Team</h1>
        <p class="animate__animated animate__fadeIn animate__delay-1s">
            Pioneering drone technology for disaster response since 2020
        </p>
<!-- Floating drone animations -->
<div class="drone-animation" style="top: 20%; left: 10%;"></div>
            <div class="drone-animation" style="top: 60%; left: 80%; animation-delay: 2s;"></div>
            <div class="drone-animation" style="top: 30%; left: 70%; animation-delay: 4s; animation-duration: 20s;"></div>
        </div>
</section>

<!-- Our Mission Section -->
<section class="mission-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="mission-content">
                    <h2><i class="fas fa-bullseye me-3"></i> Our Mission</h2>
                    <p>At Cloud Drone, we're revolutionizing disaster response through cutting-edge drone technology. Our mission is to provide rapid, efficient, and life-saving solutions during floods, wildfires, and other emergencies.</p>
                    <p>We combine advanced aerial technology with AI-powered analytics to deliver real-time situational awareness, emergency supplies, and critical support to affected communities.</p>
                    <div class="mission-stats">
                        <div class="stat-item">
                            <div class="stat-number" data-count="500">0</div>
                            <div class="stat-label">Disasters Responded</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number" data-count="25000">0</div>
                            <div class="stat-label">Lives Impacted</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mission-image">
                    <img src="images/drone-rescue.jpg" alt="Drone Rescue Mission" class="img-fluid rounded-lg">
                    <div class="image-badge">
                        <i class="fas fa-medal"></i>
                        <span>Disaster Tech Innovation Award</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Awards & Recognitions Section -->
<section class="awards-section">
    <div class="container">
        <div class="section-header text-center">
            <h2><i class="fas fa-trophy me-3"></i> Awards & Recognitions</h2>
            <p>Celebrating our journey through prestigious accolades and achievements</p>
        </div>
        
        <div class="awards-timeline">
            <!-- Award 1 -->
            <div class="award-item">
                <div class="award-content">
                    <div class="award-badge">
                        <i class="fas fa-medal gold"></i>
                        <span>1st Place</span>
                    </div>
                    <h3>UITS Postal Presentation Competition</h3>
                    <div class="award-date">2025</div>
                    <div class="award-image">
                        <img src="images/award-uits-1st.jpg" alt="UITS 1st Prize" class="img-fluid rounded-lg">
                    </div>
                    <p>Our first major achievement that set the foundation for Cloud Drone's success in academic competitions.</p>
                </div>
            </div>
            
            <!-- Award 2 -->
            <div class="award-item">
                <div class="award-content">
                    <div class="award-badge">
                        <i class="fas fa-medal silver"></i>
                        <span>2nd Place</span>
                    </div>
                    <h3>Inter-University Idea Contest at UITS</h3>
                    <div class="award-date">2024</div>
                    <div class="award-image">
                        <img src="images/award-idea-contest.jpg" alt="Idea Contest 2nd Prize" class="img-fluid rounded-lg">
                    </div>
                    <p>Team Cloud Drone participated for the first time in an inter-university idea contest program at UITS and secured 2nd place among 15 competitive teams. It was an exciting moment receiving the prize from our honorable faculty members, especially Ashraful Sir (Dean) and Al Imtiaz Sir (Head of CSE).</p>
                </div>
            </div>
            
            <!-- Award 3 -->
            <div class="award-item">
                <div class="award-content">
                    <div class="award-badge">
                        <i class="fas fa-award"></i>
                        <span>Pre-Seed Grant</span>
                    </div>
                    <h3>Entrepreneurship Innovation Hub</h3>
                    <div class="award-date">2025</div>
                    <div class="award-image">
                        <img src="images/award-pre-seed.jpg" alt="Pre-Seed Grant" class="img-fluid rounded-lg">
                    </div>
                    <p>Received 40,000 BDT in pre-seed funding to develop our prototype, validating our business model and technical approach.</p>
                </div>
            </div>

            <!-- Award paper -->
            <div class="award-item">
                <div class="award-content">
                    <div class="award-badge">
                        <i class="fas fa-award"></i>
                        <span>Newspapers Featured </span>
                    </div>
                    <h3>Got Featured in "Amader Shomoy" & "Bangladesh Post"</h3>
                    <div class="award-date">2025</div>
                    <div class="award-image">
                        <img src="images/newspaper.jpeg" alt="newspaper" class="img-fluid rounded-lg">
                    </div>
                    <p>Our first funding success, validating Cloud Drone’s business model and technical approach—marking a key step from concept to prototype.</p>
                </div>
            </div>
            
            <!-- Award 4 -->
            <div class="award-item">
                <div class="award-content">
                    <div class="award-badge">
                        <i class="fas fa-medal"></i>
                        <span>4th Place</span>
                    </div>
                    <h3>Bangladesh Youth Forum Competition</h3>
                    <div class="award-date">2025</div>
                    <div class="award-image">
                        <img src="images/award-youth-forum.jpg" alt="Youth Forum 4th Place" class="img-fluid rounded-lg">
                    </div>
                    <p>Competed against national-level startups and secured 4th position with our innovative disaster response solution.</p>
                </div>
            </div>
            
            <!-- Award 5 -->
            <div class="award-item">
                <div class="award-content">
                    <div class="award-badge">
                        <i class="fas fa-certificate"></i>
                        <span>Participation</span>
                    </div>
                    <h3>NASA Mobile App Challenge 2024</h3>
                    <div class="award-date">2024</div>
                    <div class="award-image">
                        <img src="images/award-nasa.jpg" alt="NASA Challenge" class="img-fluid rounded-lg">
                    </div>
                    <p>Represented Bangladesh in this prestigious global competition, gaining valuable experience and international exposure.</p>
                </div>
            </div>
            
            <!-- Award 6 -->
            <div class="award-item">
                <div class="award-content">
                    <div class="award-badge">
                        <i class="fas fa-star"></i>
                        <span>Selected</span>
                    </div>
                    <h3>Grameenphone GP Accelerator Program</h3>
                    <div class="award-date">2024</div>
                    <div class="award-image">
                        <img src="images/award-gp-accelerator.jpg" alt="GP Accelerator" class="img-fluid rounded-lg">
                    </div>
                    <p>Selected for Bangladesh's premier startup accelerator program, receiving mentorship and growth opportunities.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section class="achievements-section">
    <div class="container">
        <div class="section-header text-center">
            <h2><i class="fas fa-trophy me-3"></i> Our Achievements</h2>
            <p>Milestones we're proud of in our journey to make a difference</p>
        </div>
        
        <div class="achievements-grid">
            <div class="achievement-card">
                <div class="achievement-icon">
                    <i class="fas fa-helicopter"></i>
                </div>
                <h3>500+</h3>
                <p>Successful drone deployments in emergency situations</p>
            </div>
            
            <div class="achievement-card">
                <div class="achievement-icon">
                    <i class="fas fa-life-ring"></i>
                </div>
                <h3>1,200+</h3>
                <p>People directly rescued with our drone assistance</p>
            </div>
            
            <div class="achievement-card">
                <div class="achievement-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h3>12</h3>
                <p>Industry awards for innovation and humanitarian work</p>
            </div>
            
            <div class="achievement-card">
                <div class="achievement-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3>8</h3>
                <p>Countries where our technology is deployed</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section">
    <div class="container">
        <div class="section-header text-center">
            <h2><i class="fas fa-users me-3"></i> Meet Our Team</h2>
            <p>The brilliant minds behind Cloud Drone's life-saving technology</p>
        </div>
        
        <div class="team-grid">
            <!-- Team Member 1 -->
            <div class="team-card">
                <div class="team-image">
                    <img src="images/team-member1.jpg" alt="Md. Ebrahim">
                    <div class="social-links">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3>Md. Ebrahim</h3>
                    <p>Lead Developer</p>
                    <div class="expertise">
                        <span>Full Stack Developer</span>
                        <span>AI Systems</span>
                        <span>Researcher</span>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 2 -->
            <div class="team-card">
                <div class="team-image">
                    <img src="images/team-member2.jpg" alt="Motaleb Hossain Emon">
                    <div class="social-links">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3>Motaleb Hossain Emon</h3>
                    <p>Head of Operations</p>
                    <div class="expertise">
                        <span>Disaster Response</span>
                        <span>Field Operations</span>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 3 -->
            <div class="team-card">
                <div class="team-image">
                    <img src="images/team-member3.jpg" alt="Reduanul karim Abid">
                    <div class="social-links">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3>Reduanul karim Abid</h3>
                    <p>Lead Engineer</p>
                    <div class="expertise">
                        <span>Drone Design</span>
                        <span>Hardware</span>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 4 -->
            <div class="team-card">
                <div class="team-image">
                    <img src="images/team-member4.jpg" alt="David Kim">
                    <div class="social-links">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3>Hemayet Uddin</h3>
                    <p>Software Director</p>
                    <div class="expertise">
                        <span>AI Algorithms</span>
                        <span>Data Analysis</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="partners-section">
    <div class="container">
        <div class="section-header text-center">
            <h2><i class="fas fa-handshake me-3"></i> Our Partners</h2>
            <p>Collaborating with leading organizations to maximize our impact</p>
        </div>
        
        <div class="partners-grid">
            <img src="images/partner1.png" alt="United Nations">
            <img src="images/Bangladesh_Fire_Service_and_Civil_Defence.png" alt="Red Cross">
            <img src="images/brack.png" alt="Tech Foundation">
            <img src="images/partner4.png" alt="Disaster Relief Org">
            <img src="images/partner5.png" alt="Government Agency">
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
// Counter Animation for Stats
function animateCounters() {
    const counters = document.querySelectorAll('.stat-number');
    const speed = 200;
    
    counters.forEach(counter => {
        const target = +counter.getAttribute('data-count');
        const count = +counter.innerText;
        const increment = target / speed;
        
        if(count < target) {
            counter.innerText = Math.ceil(count + increment);
            setTimeout(animateCounters, 1);
        } else {
            counter.innerText = target;
        }
    });
}

// Initialize counters when section is in view
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            animateCounters();
            observer.unobserve(entry.target);
        }
    });
}, {threshold: 0.5});

const missionSection = document.querySelector('.mission-section');
if(missionSection) {
    observer.observe(missionSection);
}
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