<?php
require_once 'includes/config_session.inc.php';
require_once 'includes/signup_view.inc.php';
require_once 'includes/login_view.inc.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Register Page</title>
    <style>
        /* Root variables for consistent theming */
        :root {
            --primary: #4e73df;
            --secondary: #6c757d;
            --dark: #1b263b;
            --light: #f8f9fa;
            --danger: #e74c3c;
            --success: #28a745;
            --warning: #fd7e14;
            --info: #17a2b8;
        }
        
        /* Footer Styles */
        .footer {
            background: var(--dark);
            color: white;
            padding: 60px 0 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            margin-top: 50px;
        }
        
        .footer .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .footer h5 {
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            font-size: 1.25rem;
            color: white;
        }
        
        .footer h5::after {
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
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-links li {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }
        
        .footer-links a {
            color: #bbb;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .footer-links i {
            margin-right: 8px;
            width: 20px;
            text-align: center;
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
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
            text-decoration: none;
        }
        
        .social-icons a:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .footer-bottom {
            background: rgba(0, 0, 0, 0.2);
            padding: 20px 0;
            margin-top: 40px;
            text-align: center;
        }
        
        .footer-bottom p {
            margin: 0;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        /* Registration Form Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        header {
            background: white;
            box-shadow: 0 2px 30px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }

        .logo {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary);
        }

        .navigation {
            display: flex;
            align-items: center;
        }

        .buttonnav {
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            margin-left: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .buttonnav:hover {
            background: var(--secondary);
        }

        .buttonnav a {
            color: white;
            text-decoration: none;
        }

        .wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            margin-top: 60px;
        }

        .form-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
        }

        .form-box h2 {
            text-align: center;
            margin-bottom: 30px;
            color: var(--dark);
        }

        .input-box {
            position: relative;
            margin-bottom: 25px;
        }

        .input-box input {
            width: 100%;
            padding: 10px 10px 10px 40px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .input-box label {
            position: absolute;
            top: 10px;
            left: 40px;
            color: #666;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .input-box input:focus ~ label,
        .input-box input:valid ~ label {
            top: -10px;
            left: 10px;
            font-size: 0.8rem;
            background: white;
            padding: 0 5px;
        }

        .input-box .icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .remember-forgot label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .remember-forgot a {
            color: var(--primary);
            text-decoration: none;
        }

        .remember-forgot a:hover {
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .login-button:hover {
            background: var(--secondary);
        }

        .login-register {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
        }

        .login-register a {
            color: var(--primary);
            text-decoration: none;
        }

        .login-register a:hover {
            text-decoration: underline;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .footer .col-lg-4,
            .footer .col-lg-3,
            .footer .col-lg-2 {
                margin-bottom: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .footer {
                padding: 40px 0 0;
            }
            
            .footer h5 {
                font-size: 1.1rem;
            }
            
            .footer-links li {
                margin-bottom: 8px;
            }

            .form-box {
                padding: 30px 20px;
            }
        }

        @media (max-width: 576px) {
            .form-box {
                padding: 25px 15px;
            }
            
            .form-box h2 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <!---Navigation BAR just for main page-->
    <header>
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="logo">Cloud Drone</h2>
                <nav class="navigation">
                    <button class="buttonnav"><a href="Register_page.php">Register</a></button>
                    <button class="buttonnav"><a href="login_page.php">Login</a></button>
                </nav>
            </div>
        </div>
    </header>

    <!-----Register PAGE----->
    <div class="wrapper">
        <div class="form-box login">
            <h2>Registration</h2>
            <form action="includes/signup.inc.php" method="post">
                <div class="input-box">
                    <span class="icon"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" required>
                    <label for="">User Name</label>
                </div>

                <div class="input-box">
                    <span class="icon"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" required>
                    <label for="">Email</label>
                </div>

                <div class="input-box">
                    <span class="icon"><i class="fas fa-phone"></i></span>
                    <input type="number" name="number" required>
                    <label for="">Mobile Number</label>
                </div>

                <div class="input-box">
                    <span class="icon"><i class="fas fa-lock"></i></span>
                    <input type="password" name="pwd" required>
                    <label for="">Password</label>
                </div>
                
                <div class="input-box">
                    <span class="icon"><i class="fas fa-key"></i></span>
                    <input type="password" name="repwd" required>
                    <label for="">Retype Password</label>
                </div>

                <div class="remember-forgot">
                    <label>
                        <input type="checkbox" required> I have already read and agree with terms and conditions
                    </label>
                </div>
                <button type="submit" class="login-button">
                    Register
                </button>
                <div class="login-register">
                    <p>Already have an account?
                        <a href="login_page.php" class="register-link">
                            Login
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
    
    <?php
    check_signup_errors();
    ?>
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
                        <li><a href="index.html">Home</a></li>
                        <li><a href="call for dorne.html">Call For Drone</a></li>
                        <li><a href="weather.html">Weather Forecast</a></li>
                        <li><a href="contact.html">Flood Forecast</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Resources</h5>
                    <ul class="footer-links">
                        <li><a href="#">Disaster Preparedness</a></li>
                        <li><a href="#">Emergency Contacts</a></li>
                        <li><a href="#">Volunteer Opportunities</a></li>
                        <li><a href="#">Research Papers</a></li>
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
                <p class="mb-0">&copy; 2024 Cloud Drone. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
    <script src="js/script.js"></script>
</body>
</html>