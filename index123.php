<?php
session_start();

// Simulating the count of unread notifications (replace this with a database query in real implementation)
$notificationCount = isset($_SESSION['notifications']) ? count($_SESSION['notifications']) : 0;

// Check if this is a redirect after successful submission
$showSuccess = isset($_GET['status']) && $_GET['status'] == 'success' && isset($_SESSION['form_submitted']);
unset($_SESSION['form_submitted']); // Clear the flag after showing
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Grand Hotel.</title>
  <link rel="stylesheet" href="index123.css">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <!-- Navigation Bar -->
  <nav class="navbar">
    <div class="navbar-container">
      <!-- Left - Hotel Name -->
      <div class="navbar-brand">
        <a href="index123.php" class="href"><h1>Grand Hotel.</h1></a>
      </div>
      

      <!-- Middle - Navigation Links -->
      <div class="navbar-menu">
        <a href="index123.php" class="nav-link">Home</a>
        <a href="#services" class="nav-link">Services</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#contact" class="nav-link">Contact</a>
      </div>
      
      <div class="navbar-right">
        <!-- Notification Bell -->
        <div class="notification-container">
          <a href="notifications.php" class="notification-link">
            <i class="fas fa-bell"></i>
            <?php if ($notificationCount > 0): ?>
              <span class="notification-badge"><?php echo $notificationCount; ?></span>
            <?php endif; ?>
          </a>
        </div>

      <!-- Right - Profile Dropdown -->
      <div class="navbar-profile">
        <button class="profile-button" id="profileButton">
          <i class="fas fa-user"></i>
          <i class="fas fa-chevron-down"></i>
        </button>
        
        <div class="profile-dropdown" id="profileDropdown">
          <a href="profile.php" class="dropdown-item">
            <i class="fas fa-user-circle"></i> Profile
          </a>
          <a href="logout.php" class="dropdown-item">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        </div>
      </div>

      <!-- Mobile menu button -->
      <div class="mobile-menu-button">
        <button id="mobileMenuButton">
          <i class="fas fa-bars"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
      <a href="#" class="mobile-link active">Home</a>
      <a href="#services" class="mobile-link">Services</a>
      <a href="#about" class="mobile-link">About</a>
      <a href="#contact" class="mobile-link">Contact</a>
      
      <div class="mobile-divider"></div>
      <a href="/profile" class="mobile-link">
        <i class="fas fa-user-circle"></i> Profile
      </a>
      <a href="/logout" class="mobile-link">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </nav>

   <!-- Homepage -->
    <!-- Hero Section -->
  <section class="hero-section">
    <!-- Background Image -->
    <div class="background-image" style="background-image: url('images/reception.jpeg');"></div>

    <!-- Dark Overlay -->
    <div class="overlay"></div>

    <!-- Content Container -->
    <div class="content-container">
      <!-- Left Side: Text and Button -->
      <div class="left-content">
        <h2>Welcome to our hotel</h2>
        <h1>Grand Hotel.</h1>
        <p>Experience luxury and comfort like never before. Book your stay with us today!</p>
        <a href="index123.php#services" class="href"><button class="explore-btn" id="exploreBtn">Explore</button></a>
      </div>
    </div>
  </section>
  

  <!--
      <div class="slide" style="background-image: url('images/dining.jpeg')">
        <div class="slide-message">
          <h2>where you can <br>Explore Our dining Services,</h2>
        </div>
      </div>
      
      <div class="slide" style="background-image: url('images/bedroom.jpeg')">
        <div class="slide-message">
          <h2>Book our rooms and spend your time,</h2>
        </div>
      </div>
      
      <div class="slide" style="background-image: url('images/gym.jpeg')">
        <div class="slide-message">
          <h2>Do your workouts on our Gym,</h2>
        </div>
      </div>
      
      <div class="slide" style="background-image: url('images/swimming.jpeg')">
        <div class="slide-message">
          <h2>Enjoy yourself and family in our swimming pools,</h2>
        </div>
      </div>
      
      <div class="slide" style="background-image: url('images/spa1.jpeg')">
        <div class="slide-message">
          <h2>Book a session for spa and other services</h2>
        </div>
      </div>
    
    </div>-->
  </main>

  <!-- Services Section -->
  <section id="services" class="services-section">
    <div class="container">
      <h1 class="pages-title">Our Services</h1>
      
      <div class="services-grid">
        <!-- Room Services -->
        <a href="rooms1.php" class="service-card">
          <div class="service-image">
            <img src="images/Room.jpeg" alt="Room Services">
          </div>
          <div class="service-content">
            <h2>Room Services</h2>
            <p class="full-description">Experience comfort like never before with our premium rooms, featuring cozy interiors, modern amenities, and 24/7 customer support.</p>
            <p class="short-description">Luxurious rooms with premium amenities and 24/7 support.</p>
            <div class="view-more">View more →</div>
          </div>
        </a>

        <!-- Food & Drinks -->
        <a href="food.php" class="service-card">
          <div class="service-image">
            <img src="images/food.jpeg" alt="Food & Drinks">
          </div>
          <div class="service-content">
            <h2>Food & Drinks</h2>
            <p class="full-description">Savor delicious gourmet meals prepared by top chefs, offering a variety of cuisines to satisfy every taste.</p>
            <p class="short-description">Gourmet meals from top chefs in various cuisines.</p>
            <div class="view-more">View more →</div>
          </div>
        </a>

        <!-- Gym & Fitness -->
        <a href="home.php" class="service-card">
          <div class="service-image">
            <img src="images/gym.jpeg" alt="Gym & Fitness">
          </div>
          <div class="service-content">
            <h2>Gym & Fitness</h2>
            <p class="full-description">Stay fit and healthy in our fully-equipped gym, featuring the latest workout machines and personal training services.</p>
            <p class="short-description">Modern gym with latest equipment and personal trainers.</p>
            <div class="view-more">View more →</div>
          </div>
        </a>

        <!-- Swimming Pool -->
        <a href="Swim.php" class="service-card">
          <div class="service-image">
            <img src="images/swimmingpool.jpeg" alt="Swimming Pool">
          </div>
          <div class="service-content">
            <h2>Swimming Pool</h2>
            <p class="full-description">Take a refreshing dip in our luxury swimming pool, perfect for both relaxation and fun-filled activities.</p>
            <p class="short-description">Luxury pool for relaxation and recreation.</p>
            <div class="view-more">View more →</div>
          </div>
        </a>

        <!-- Spa & Wellness -->
        <a href="spa.php" class="service-card">
          <div class="service-image">
            <img src="images/spa.jpeg" alt="Spa & Wellness">
          </div>
          <div class="service-content">
            <h2>Spa & Wellness</h2>
            <p class="full-description">Indulge in a serene spa experience with our rejuvenating massages, facials, and wellness treatments.</p>
            <p class="short-description">Serene spa with rejuvenating treatments.</p>
            <div class="view-more">View more →</div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- ABOUT US -->
  <section id="about" class="about-content" style="background-image: url('images/triangles (4).png'); 
           background-size: cover; 
           background-position: center; 
           background-repeat: no-repeat;">
    <div class="about-container ">
      
      <h1 class="pages-title">About Us</h1>
      
      <div class="about-grid">
        <div class="about-text">
          <h2>Grand Hotel.</h2>
          <p> Welcome to Grand Hotel, where comfort meets affordability.  </p>
          <p>Our hotel provides excellent service combined with affordable rates to fulfill the needs of
             both professional clients and vacation seekers. Our establishment provides neat accommodations along 
             with helpful staff and practical facilities to create a
             homey environment that remains affordable for any length of your visit.</p>
        </div>
        <div class="about-image">
          <img src="images/download.jpeg" alt="hotelin lobby">
        </div>
      </div>
      
      <div class="about-values">
        <h2>Our Values</h2>
        <div class="values-grid">
          <div class="value-card">
            <div class="value-icon">
              <i class="fas fa-star"></i>
            </div>
            <h3>Customer Satisfaction</h3>
            <p>Grand Hotel focuses on making guests feel comfortable through personalized
               care which maintains the sense of importance for each person who stays with us.</p>
          </div>
          <div class="value-card">
            <div class="value-icon">
              <i class="fas fa-leaf"></i>
            </div>
            <h3>Excellence in Service</h3>
            <p>Our team provides an exceptional customer experience that extends 
              to every hotel service including both booking reservations and spa services.</p>
          </div>
          <div class="value-card">
            <div class="value-icon">
              <i class="fas fa-heart"></i>
            </div>
            <h3>Affordable Luxury</h3>
            <p>Our prices are reasonably affordable yet our service quality ranks at the highest five-star level.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!--Contact -->
  <section id="contact" class="contact-content" style="background-image: url('images/triangles (4).png'); 
           background-size: cover; 
           background-position: center; 
           background-repeat: no-repeat;">
    <div class="contact-container" >
      <h1 class="pages-title">Contact Us</h1>
      
      <div class="contact-grid">
        <!-- Left Side - Contact Information -->
        <div class="contact-info">
          <!-- Call Information -->
          <div class="info-section">
            <h3>
              <i class="fas fa-phone"></i> Call Us
            </h3>
            <ul>
              <li>
                <p><strong>Customer Support</strong></p>
                <a href="tel:+254700000000" class="phone-link">
                  <i class="fas fa-phone"></i>
                  +254 712345678
                </a>
                <p class="schedule">24/7 available</p>
              </li>
              <li>
                <p><strong>Reservations</strong></p>
                <a href="tel:+254711111111" class="phone-link">
                  <i class="fas fa-phone"></i>
                  +254 71234567
                </a>
                <p class="schedule">24/7 Available</p>
              </li>
            </ul>
          </div>
          
          <!-- Social Media Links -->
          <div class="info-section">
            <h3>
              <i class="fas fa-envelope"></i> Connect With Us
            </h3>
            <div class="social-icons">
              <a href="https://facebook.com" class="social-icon">
                <i class="fab fa-facebook-f"></i>
              </a>
              <a href="https://twitter.com" class="social-icon">
                <i class="fab fa-twitter"></i>
                <i class="fa-brands fa-x-twitter"></i>
              </a>
              <a href="https://instagram.com" class="social-icon">
                <i class="fab fa-instagram"></i>
              </a>
              <a href="https://whatsapp.com" class="social-icon">
                <i class="fab fa-whatsapp"></i>
              </a>
            </div>
            <div class="email-info">
              <p><strong>Email</strong></p>
              <a href="mailto:contact@Shelter.com" class="email-link">
                <i class="fas fa-envelope"></i>
                contact@GrandHotel.com
              </a>
            </div>
            <div class="address-info">
              <p><strong>Address</strong></p>
              <p> Kirinyaga, Kenya</p>
            </div>
          </div>
        </div>
        




        <!-- Right Side - Send Us a Message Form -->
        <div class="contact-container">
        <h1>Send Message</h1>
        
        <?php if ($showSuccess): ?>
            <div class="success-message">
                Thank you! Your message has been sent successfully. We'll get back to you soon.
            </div>
        <?php endif; ?>
        
        <form action="submit_contact.php" method="POST">
            <div class="form-group">
                <label for="username">Name:</label>
                <input type="text" id="username" name="username" required
                       value="<?php echo isset($_SESSION['form_data']['username']) ? htmlspecialchars($_SESSION['form_data']['username']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required
                       value="<?php echo isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="5" required><?php 
                    echo isset($_SESSION['form_data']['message']) ? htmlspecialchars($_SESSION['form_data']['message']) : '';
                ?></textarea>
            </div>
            
            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>
  
</div>



  </section>

  <!-- Footer section-->
  <footer class="footer">
    <div class="footer-container">
      <!-- Brand Section -->
      <div class="footer-section">
        <h2>Grand Hotel</h2>
        <p>
          Experience luxury and comfort in our premium accommodations. Where every stay becomes an unforgettable memory.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="footer-section">
        <h3>Quick Links</h3>
        <ul class="footer-links">
          <li><a href="#">Home</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>

      <!-- Services -->
      <div class="footer-section">
        <h3>Services</h3>
        <ul class="footer-links">
          <li>Room Service</li>
          <li>Restaurant & Bar</li>
          <li>Spa & Wellness</li>
          <li>Gym & Fitness</li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="footer-section">
        <h3>Contact Info</h3>
        <ul class="footer-info">
          <li>Nairobi, KENYA</li>
          <li>+254 712345678</li>
          <li>contact@Grandhotel.com</li>
        </ul>
        
        <!-- Social Media Links -->
        <div class="social-links">
          <a href="https://facebook.com" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="https://twitter.com" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="https://instagram.com" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="https://whatsapp.com" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-whatsapp"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Copyright -->
    <div class="copyright">
      <p>© <span id="currentYear"></span> Grand Hotel. All rights reserved.</p>
    </div>
  </footer>

  <script src="script.js"></script>
  <script src="main.js"></script>
  
</body>
</html>
