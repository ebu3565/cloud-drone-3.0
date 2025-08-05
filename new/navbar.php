<?php 
session_start(); // THIS MUST BE AT THE VERY TOP OF THE FILE
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
      :root {
        --primary: #4361ee;
        --secondary: #3f37c9;
        --accent: #4cc9f0;
        --dark: #1b263b;
        --light: #f8f9fa;
      }
      
      body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
        overflow-x: hidden;
        padding-top: 80px; /* Added to account for fixed navbar */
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
        
        .cta-buttons {
          display: none;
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
    </style>
  </head>
  <body>
    <!-- Enhanced Navbar -->
    <header class="site-navbar">
      <div class="container-fluid">
        <div class="row align-items-center no-gutters">
          <div class="site-logo col-6 col-md-2">
            <a href="index.html" class="d-flex align-items-center">
              <img src="images/Leonardo_Phoenix_10_Design_a_modern_sleek_logo_for_a_tech_comp_2.jpg" alt="Cloud Drone Logo" class="logo-img">
              <span>Cloud Drone</span>
            </a>
          </div>

          <nav class="mx-auto site-navigation col-md-6 d-none d-lg-block">
            <ul class="site-menu js-clone-nav ml-0 pl-0">
              <li><a href="index.html" class="nav-link active">Home</a></li>
              <li><a href="about.html">About</a></li>
              <li class="has-children">
                <a href="job-listings.html">Jobs <i class="fas fa-chevron-down ml-1" style="font-size: 0.7rem;"></i></a>
                <ul class="dropdown">
                  <li><a href="job-listings.html">Browse Jobs</a></li>
                  <li><a href="job-single.html">Job Details</a></li>
                </ul>
              </li>
              <li class="has-children">
                <a href="services.html">Pages <i class="fas fa-chevron-down ml-1" style="font-size: 0.7rem;"></i></a>
                <ul class="dropdown">
                  <li><a href="services.html">Services</a></li>
                  <li><a href="blog.html">Blog</a></li>
                  <li><a href="portfolio.html">Portfolio</a></li>
                  <li><a href="testimonials.html">Testimonials</a></li>
                  <li><a href="faq.html">FAQ</a></li>
                </ul>
              </li>
              <li><a href="blog.html">Blog</a></li>
              <li><a href="contact.html">Contact</a></li>
            </ul>
          </nav>
          
          
          <div class="right-cta-menu text-right col-6 col-md-2 d-flex align-items-center">
    <?php if(isset($_SESSION['user_id'])): ?>
        <!-- Display when user is logged in -->
        <div class="dropdown">
            <button class="btn btn-primary-custom dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><span class="dropdown-item-text">
                    <i class="fas fa-envelope me-2"></i> <?php echo htmlspecialchars($_SESSION['email']); ?>
                </span></li>
                <?php if(isset($_SESSION['phone'])): ?>
                <li><span class="dropdown-item-text">
                    <i class="fas fa-phone me-2"></i> <?php echo htmlspecialchars($_SESSION['phone']); ?>
                </span></li>
                <?php endif; ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
            </ul>
        </div>
    <?php else: ?>
        <!-- Display when user is not logged in -->
        <div class="cta-buttons ml-auto d-none d-lg-flex">
            <a href="../Register_page.php" class="btn btn-outline-custom">
                <i class="fas fa-user-plus mr-1"></i> Register
            </a>
            <a href="../login_page.php" class="btn btn-primary-custom ml-2">
                <i class="fas fa-sign-in-alt mr-1"></i> Login
            </a>
        </div>
    <?php endif; ?>
    
    <a href="#" class="site-menu-toggle js-menu-toggle d-inline-block d-lg-none ml-3">
        <i class="fas fa-bars"></i>
    </a>
</div>


    <!-- Mobile Menu Overlay -->
    <div class="mobile-menu-overlay"></div>
    
    <!-- Mobile Menu -->
    <div class="site-mobile-menu">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close js-menu-toggle">
          <i class="fas fa-times"></i>
        </div>
      </div>
      <div class="site-mobile-menu-body">
        <ul class="site-menu">
          <li><a href="index.html" class="nav-link active">Home</a></li>
          <li><a href="about.html">About</a></li>
          <li class="has-children">
            <a href="javascript:void(0)">Jobs <i class="fas fa-chevron-down float-right mt-1"></i></a>
            <ul class="dropdown">
              <li><a href="job-listings.html">Browse Jobs</a></li>
              <li><a href="job-single.html">Job Details</a></li>
            </ul>
          </li>
          <li class="has-children">
            <a href="javascript:void(0)">Pages <i class="fas fa-chevron-down float-right mt-1"></i></a>
            <ul class="dropdown">
              <li><a href="services.html">Services</a></li>
              <li><a href="blog.html">Blog</a></li>
              <li><a href="portfolio.html">Portfolio</a></li>
              <li><a href="testimonials.html">Testimonials</a></li>
              <li><a href="faq.html">FAQ</a></li>
            </ul>
          </li>
          <li><a href="blog.html">Blog</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
        
        <div class="mobile-cta-buttons">
    <?php if(isset($_SESSION['user_id'])): ?>
        <div class="user-info mb-3 text-center">
            <p class="mb-1">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p class="small text-muted mb-2"><?php echo htmlspecialchars($_SESSION['email']); ?></p>
            <?php if(isset($_SESSION['phone'])): ?>
            <p class="small text-muted mb-2"><?php echo htmlspecialchars($_SESSION['phone']); ?></p>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-outline-custom btn-sm">
                <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </a>
        </div>
    <?php else: ?>
        <a href="../Register_page.php" class="btn btn-outline-custom">
            <i class="fas fa-user-plus mr-1"></i> Register
        </a>
        <a href="../login_page.php" class="btn btn-primary-custom">
            <i class="fas fa-sign-in-alt mr-1"></i> Login
        </a>
    <?php endif; ?>
</div>
      </div>
    </div>



    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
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