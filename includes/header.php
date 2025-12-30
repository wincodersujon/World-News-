<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>World News</title>
    
    <!-- Bootstrap CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        /* Custom Logo Styling with Animations */
        .navbar-brand {
            padding: 0;
            margin-right: 15px;
            position: relative;
            overflow: hidden;
        }
        
        .custom-logo {
            height: 90px;
            width: 180px;
            max-height: 55px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            padding: 5px 0;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
            animation: logoEntrance 1s ease-out;
            position: relative;
            z-index: 2;
        }
        
        /* Logo Entrance Animation */
        @keyframes logoEntrance {
            0% {
                opacity: 0;
                transform: translateY(-20px) scale(0.8);
                filter: blur(5px);
            }
            50% {
                transform: translateY(5px) scale(1.05);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }
        
        /* Hover Effects */
        .navbar-brand:hover .custom-logo {
            transform: scale(1.1) rotate(2deg);
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));
        }
        
        /* Click Animation */
        .navbar-brand:active .custom-logo {
            transform: scale(0.95);
            transition: all 0.1s ease;
        }
        
        /* Logo Glow Effect */
        .navbar-brand::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: translate(-50%, -50%) scale(0);
            transition: all 0.5s ease;
            border-radius: 50%;
            z-index: 1;
        }
        
        .navbar-brand:hover::before {
            transform: translate(-50%, -50%) scale(2);
        }
        
        /* Pulse Animation for Logo */
        @keyframes logoPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(255, 255, 255, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
            }
        }
        
        .navbar-brand:hover .custom-logo {
            animation: logoPulse 2s infinite;
        }
        
        /* Navbar adjustments for better logo fit */
        .navbar {
            padding: 8px 0;
            min-height: 70px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        /* Navbar Scroll Effect */
        .navbar.scrolled {
            padding: 5px 0;
            min-height: 65px;
            background: rgba(26, 26, 26, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .navbar-nav {
            align-items: center;
        }
        
        .nav-link {
            font-weight: 500;
            margin: 0 8px;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        /* Logo Loading Animation */
        .logo-loading {
            animation: logoSpin 2s linear infinite;
        }
        
        @keyframes logoSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Floating Animation */
        @keyframes logoFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        
        .navbar-brand:hover .custom-logo {
            animation: logoFloat 3s ease-in-out infinite;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .custom-logo {
                height: 40px;
                max-height: 45px;
            }
            
            .navbar {
                min-height: 60px;
            }
        }
        
        @media (max-width: 576px) {
            .custom-logo {
                height: 35px;
                max-height: 40px;
            }
            
            .navbar {
                min-height: 55px;
            }
        }
        
        /* Logo Badge Animation */
        .logo-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: bold;
            animation: badgeBounce 2s infinite;
            z-index: 3;
        }
        
        @keyframes badgeBounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-5px); }
            60% { transform: translateY(-3px); }
        }
    </style>
</head>
<body>
    <nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-dark" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="images/logo.png" class="custom-logo" alt="World News">
            </a>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home mr-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about-us.php">
                            <i class="fas fa-info-circle mr-1"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-newspaper mr-1"></i> News
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact-us.php">
                            <i class="fas fa-envelope mr-1"></i> Contact us
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/">
                            <i class="fas fa-user-shield mr-1"></i> Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- JavaScript for additional animations -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Navbar scroll effect
            $(window).scroll(function() {
                if ($(this).scrollTop() > 50) {
                    $('#mainNav').addClass('scrolled');
                } else {
                    $('#mainNav').removeClass('scrolled');
                }
            });
            
            // Logo click animation
            $('.navbar-brand').on('click', function() {
                $('.custom-logo').addClass('logo-loading');
                setTimeout(function() {
                    $('.custom-logo').removeClass('logo-loading');
                }, 1000);
            });
            
            // Logo hover sound effect (optional)
            $('.navbar-brand').hover(
                function() {
                    // Add hover sound here if needed
                    console.log('Logo hovered');
                },
                function() {
                    console.log('Logo hover ended');
                }
            );
            
            // Remove badge after 5 seconds
            setTimeout(function() {
                $('.logo-badge').fadeOut();
            }, 5000);
        });
    </script>
</body>
</html>