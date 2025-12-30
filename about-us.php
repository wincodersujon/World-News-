<?php
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Learn about World News - your one-stop platform for global news and information">
    <meta name="author" content="World News">
    
    <title>World News | About us</title>
    
    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Custom styles for this template -->
    <link href="css/modern-business.css" rel="stylesheet">
    
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://picsum.photos/seed/newsroom/1920/400.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 40px;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 30px;
            padding-bottom: 15px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background-color: #007bff;
        }
        
        .team-member {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .team-member img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 5px solid #f8f9fa;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .team-member:hover img {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .feature-box {
            text-align: center;
            padding: 30px 20px;
            margin-bottom: 30px;
            border-radius: 5px;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
        }
        
        .feature-box:hover {
            background-color: #e9ecef;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .feature-box i {
            font-size: 3rem;
            color: #007bff;
            margin-bottom: 20px;
        }
        
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        
        .timeline:before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 100%;
            background: #007bff;
        }
        
        .timeline-item {
            margin-bottom: 50px;
            position: relative;
        }
        
        .timeline-content {
            position: relative;
            width: 45%;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        
        .timeline-item:nth-child(odd) .timeline-content {
            margin-left: auto;
        }
        
        .timeline-dot {
            position: absolute;
            width: 20px;
            height: 20px;
            background: #007bff;
            border-radius: 50%;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1;
        }
        
        @media (max-width: 768px) {
            .timeline:before {
                left: 30px;
            }
            
            .timeline-content {
                width: calc(100% - 60px);
                margin-left: 60px !important;
            }
            
            .timeline-dot {
                left: 30px;
            }
        }
        
        .stats-section {
            background-color: #007bff;
            color: white;
            padding: 60px 0;
            margin-top: 40px;
        }
        
        .stat-item {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .stat-item i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <?php include('includes/header.php');?>
    
    <!-- Hero Section -->
    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 font-weight-bold">About World News</h1>
            <p class="lead">Your one-stop platform for global news and information</p>
        </div>
    </div>
    
    <!-- Page Content -->
    <div class="container">
        <!-- Breadcrumb -->
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="index.php">Home</a>
            </li>
            <li class="breadcrumb-item active">About</li>
        </ol>
        
        <!-- About Section -->
        <section class="mb-5">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="section-title text-center">Our Story</h2>
                    <div class="lead text-center mb-4">
                        World News is your one-stop platform for global news and information. We are committed to delivering reliable and timely news from around the world.
                    </div>
                    <p>
                        Founded in 2015, World News has grown from a small team of passionate journalists to a global platform serving millions of readers each month. Our mission is to provide comprehensive, unbiased, and insightful coverage of events that shape our world.
                    </p>
                    <p>
                        We believe in the power of information to inspire, empower, and drive change. Our dedicated team works around the clock to bring you stories from every corner of the globe, covering politics, business, technology, culture, and more.
                    </p>
                    <p>
                        At World News, we're not just a news source – we're a community. We encourage discussion, debate, and diverse perspectives. Our user-friendly interface makes it easy to browse headlines, dive deep into articles, and engage with other readers who share your passion for understanding the world.
                    </p>
                </div>
            </div>
        </section>
        
        <!-- Features Section -->
        <section class="mb-5">
            <h2 class="section-title text-center">What We Offer</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-globe-americas"></i>
                        <h4>Global Coverage</h4>
                        <p>Comprehensive news from every continent, ensuring you stay informed about world events.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-users"></i>
                        <h4>Expert Team</h4>
                        <p>Our experienced journalists and analysts provide in-depth coverage and unique perspectives.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-comments"></i>
                        <h4>Community Discussion</h4>
                        <p>Join the conversation with readers from around the world in our moderated discussion forums.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-clock"></i>
                        <h4>24/7 Updates</h4>
                        <p>Breaking news alerts and continuous updates keep you informed as events unfold.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-mobile-alt"></i>
                        <h4>Mobile Friendly</h4>
                        <p>Access World News on any device with our responsive design and dedicated mobile apps.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <i class="fas fa-newspaper"></i>
                        <h4>In-depth Analysis</h4>
                        <p>Go beyond headlines with our comprehensive analysis and special reports.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Team Section -->
        <section class="mb-5">
            <h2 class="section-title text-center">Our Leadership Team</h2>
            <div class="row">
                <div class="col-md-3">
                    <div class="team-member">
                        <img src="https://topsourcecode.com/images/tsc.png" alt="CEO">
                        <h4>Top Source Code</h4>
                        <p class="text-muted">CEO & Founder</p>
                        <p>Former international correspondent with 15+ years in journalism.</p>
                        <div class="social-links">
                            <a href="https://www.linkedin.com/in/sujon-biswas/"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="team-member">
                        <img src="https://topsourcecode.com/images/tsc.png" alt="Editor">
                        <h4>Win Coder Sujon</h4>
                        <p class="text-muted">Editor-in-Chief</p>
                        <p>Pulitzer Prize winner with expertise in political analysis.</p>
                        <div class="social-links">
                            <a href="https://www.linkedin.com/in/sujon-biswas/"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="team-member">
                        <img src="https://topsourcecode.com/images/tsc.png" alt="CTO">
                        <h4>Top Source Code</h4>
                        <p class="text-muted">Chief Technology Officer</p>
                        <p>Tech innovator focused on delivering news in the digital age.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="team-member">
                        <img src="https://topsourcecode.com/images/tsc.png" alt="Director">
                        <h4>Win Coder Sujon</h4>
                        <p class="text-muted">News Director</p>
                        <p>Veteran journalist with extensive experience in international reporting.</p>
                        <div class="social-links">
                            <a href="https://www.youtube.com/@wincodersujon"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Timeline Section -->
        <section class="mb-5">
            <h2 class="section-title text-center">Our Journey</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2015 - The Beginning</h4>
                        <p>World News launched with a small team of 5 journalists covering international events.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2017 - Expansion</h4>
                        <p>Opened bureaus in 10 countries and expanded our team to 50 journalists worldwide.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2019 - Digital Innovation</h4>
                        <p>Launched our mobile apps and introduced AI-powered news recommendations.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2021 - Award Recognition</h4>
                        <p>Received the Excellence in Journalism Award for our investigative reporting series.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2023 - Global Reach</h4>
                        <p>Now serving over 10 million monthly readers across 150 countries.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Mission & Vision Section -->
        <section class="mb-5">
            <div class="row">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Our Mission</h3>
                            <p class="card-text">To deliver accurate, timely, and comprehensive news that empowers our readers to make informed decisions. We strive to uphold the highest standards of journalism while providing a platform for diverse voices and perspectives.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Our Vision</h3>
                            <p class="card-text">To be the world's most trusted source of news and information, fostering global understanding through quality journalism. We envision a world where everyone has access to reliable information that helps them understand and engage with the complex issues shaping our future.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    
    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-newspaper"></i>
                        <div class="stat-number">5000+</div>
                        <div>Articles Published Monthly</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-globe"></i>
                        <div class="stat-number">150+</div>
                        <div>Countries Covered</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-users"></i>
                        <div class="stat-number">10M+</div>
                        <div>Monthly Readers</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <i class="fas fa-award"></i>
                        <div class="stat-number">25+</div>
                        <div>Journalism Awards</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include('includes/footer.php');?>

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript for animations -->
    <script>
        // Animate timeline items when they come into view
        $(window).scroll(function() {
            $('.timeline-item').each(function() {
                var position = $(this).position().top;
                var scroll = $(window).scrollTop();
                var windowHeight = $(window).height();
                
                if (scroll > position - windowHeight + 200) {
                    $(this).addClass('animated');
                }
            });
        });
        
        // Counter animation for stats
        function animateCounters() {
            $('.stat-number').each(function() {
                var $this = $(this);
                var countTo = $this.text().replace(/\D/g, '');
                
                $({ countNum: 0 }).animate({
                    countNum: countTo
                }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function() {
                        $this.text(Math.floor(this.countNum).toLocaleString() + '+');
                    },
                    complete: function() {
                        $this.text(this.countNum.toLocaleString() + '+');
                    }
                });
            });
        }
        
        // Trigger counter animation when stats section is in view
        $(window).scroll(function() {
            var statsSection = $('.stats-section');
            var position = statsSection.position().top;
            var scroll = $(window).scrollTop();
            var windowHeight = $(window).height();
            
            if (scroll > position - windowHeight + 100 && !statsSection.hasClass('animated')) {
                statsSection.addClass('animated');
                animateCounters();
            }
        });
    </script>
</body>
</html>