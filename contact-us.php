<?php
include('includes/config.php');

// Handle form submission
if(isset($_POST['submit'])) {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $submissionDate = date('Y-m-d H:i:s');
    
    // Insert into database
    $query = mysqli_query($con, "INSERT INTO tblcontact (Name, Email, Subject, Message, PostingDate) VALUES ('$name', '$email', '$subject', '$message', '$submissionDate')");
    
    if($query) {
        $successMessage = "Thank you for your message! We'll get back to you soon.";
    } else {
        $errorMessage = "Sorry, there was an error submitting your message. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Contact World News - Get in touch with our team for inquiries, feedback, or news tips">
    <meta name="author" content="World News">
    
    <title>World News | Contact us</title>
    
    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Custom styles for this template -->
    <link href="css/modern-business.css" rel="stylesheet">
    
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://picsum.photos/seed/contact/1920/400.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 40px;
        }
        
        .contact-info-card {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .contact-info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .contact-info-card i {
            font-size: 2.5rem;
            color: #007bff;
            margin-bottom: 20px;
        }
        
        .contact-form {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #0069d9;
            border-color: #0062cc;
            transform: translateY(-2px);
        }
        
        .map-container {
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }
        
        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            background-color: #f8f9fa;
            border-radius: 50%;
            margin-right: 10px;
            color: #007bff;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background-color: #007bff;
            color: white;
            transform: translateY(-3px);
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
            left: 0;
            width: 50px;
            height: 3px;
            background-color: #007bff;
        }
        
        .office-hours {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 30px;
        }
        
        .office-hours h5 {
            margin-bottom: 15px;
            color: #007bff;
        }
        
        .office-hours ul {
            list-style: none;
            padding: 0;
        }
        
        .office-hours ul li {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .office-hours ul li:last-child {
            border-bottom: none;
        }
        
        .feedback-message {
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
        }
        
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <?php include('includes/header.php');?>
    
    <!-- Hero Section -->
    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 font-weight-bold">Contact Us</h1>
            <p class="lead">We'd love to hear from you. Get in touch with our team.</p>
        </div>
    </div>
    
    <!-- Page Content -->
    <div class="container">
        <!-- Breadcrumb -->
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="index.php">Home</a>
            </li>
            <li class="breadcrumb-item active">Contact</li>
        </ol>
        
        <!-- Contact Information Section -->
        <section class="mb-5">
            <h2 class="section-title">Get in Touch</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="contact-info-card text-center">
                        <i class="fas fa-map-marker-alt"></i>
                        <h4>Address</h4>
                        <p>Dhaka, Bangladesh</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info-card text-center">
                        <i class="fas fa-phone-alt"></i>
                        <h4>Phone</h4>
                        <p>+88 01688238801</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-info-card text-center">
                        <i class="fas fa-envelope"></i>
                        <h4>Email</h4>
                        <p>sujoncse26@gmail.com</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Contact Form and Map Section -->
        <div class="row">
            <div class="col-lg-6">
                <div class="contact-form">
                    <h2 class="section-title">Send us a Message</h2>
                    <p>If you have any questions, feedback, or news tips, please don't hesitate to reach out to us using the form below.</p>
                    
                    <form id="contactForm" method="post" action="">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary">Send Message</button>
                    </form>
                    
                    <?php if(isset($successMessage)) { ?>
                        <div class="feedback-message success-message">
                            <?php echo $successMessage; ?>
                        </div>
                    <?php } ?>
                    
                    <?php if(isset($errorMessage)) { ?>
                        <div class="feedback-message error-message">
                            <?php echo $errorMessage; ?>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.897620987427!2d90.41252331498194!3d23.748571384587!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b7a5a5a5a5%3A0x5a5a5a5a5a5a5a5a!2sDhaka%2C%20Bangladesh!5e0!3m2!1sen!2sbd!4v1629123456789!5m2!1sen!2sbd" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                
                <div class="office-hours">
                    <h5>Office Hours</h5>
                    <ul>
                        <li>
                            <span>Monday - Friday</span>
                            <span>9:00 AM - 6:00 PM</span>
                        </li>
                        <li>
                            <span>Saturday</span>
                            <span>10:00 AM - 4:00 PM</span>
                        </li>
                        <li>
                            <span>Sunday</span>
                            <span>Closed</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Additional Information Section -->
        <section class="mt-5">
            <div class="row">
                <div class="col-lg-6">
                    <h2 class="section-title">Other Ways to Reach Us</h2>
                    <p>Aside from sending us a direct message, you can also connect with us through the following channels:</p>
                    
                    <div class="social-links mt-3">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                    
                    <div class="mt-4">
                        <h5>For Press Inquiries</h5>
                        <p>If you're a member of the press seeking information about World News, please email us at <a href="mailto:press@worldnews.com">press@worldnews.com</a></p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title">Frequently Asked Questions</h2>
                    <div class="accordion" id="faqAccordion">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        How can I submit a news tip?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#faqAccordion">
                                <div class="card-body">
                                    You can submit news tips through our contact form above or by emailing us directly at <a href="mailto:tips@worldnews.com">tips@worldnews.com</a>. All submissions are kept confidential.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        How do I report an error in an article?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#faqAccordion">
                                <div class="card-body">
                                    We strive for accuracy in all our reporting. If you spot an error, please use the contact form above or email <a href="mailto:corrections@worldnews.com">corrections@worldnews.com</a> with details about the article and the error.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Can I republish your content?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#faqAccordion">
                                <div class="card-body">
                                    Our content is protected by copyright. For republication requests, please contact our permissions department at <a href="mailto:permissions@worldnews.com">permissions@worldnews.com</a>.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    
    <!-- Footer -->
    <?php include('includes/footer.php');?>

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- Contact Form Validation -->
    <script>
        $(document).ready(function() {
            // Auto-hide success message after 5 seconds
            setTimeout(function() {
                $(".success-message").fadeOut();
            }, 5000);
            
            // Auto-hide error message after 5 seconds
            setTimeout(function() {
                $(".error-message").fadeOut();
            }, 5000);
        });
    </script>
</body>
</html>