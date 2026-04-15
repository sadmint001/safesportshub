<?php
// index.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'includes/db_connect.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Get database connection using singleton pattern
try {
    $conn = Database::getInstance()->getConnection();
} catch (RuntimeException $e) {
    die("Database connection error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SafeSportsHub | Premium Sports Experience</title>
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- Bootstrap CSS (Still used for grid/modals but styled over) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/styles.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="home">
  <!-- Background Orbs -->
  <div class="bg-orbs">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
  </div>

  <!-- Navigation -->
  <?php include 'includes/navigation.php'; ?>

  <!-- Hero Section -->
  <section id="hero" class="hero-section" style="background-image: url('assets/images/hero-bg.jpg'); background-size: cover; background-position: center;">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
      <div class="hero-heading animate-in" data-speed="2">
        <span class="hero-top-label">— Premium Sports Experience —</span>
        <h1 class="hero-title">
          <span class="hero-line hero-line-1">
            <span class="outline-text">Elevate</span>
            <span class="fill-text">Your</span>
          </span>
          <span class="hero-line hero-line-2">
            <span class="accent-text">Performance</span>
          </span>
        </h1>
        <div class="hero-title-decoration">
          <span class="deco-line"></span>
          <span class="deco-diamond"><i class="fas fa-diamond"></i></span>
          <span class="deco-line"></span>
        </div>
      </div>
      <p class="animate-in" style="animation-delay: 0.2s;" data-speed="1.2">Experience the future of sports with premium gear and world-class training techniques.</p>
      <div class="animate-in d-flex justify-content-center gap-3" style="animation-delay: 0.4s;">
        <a href="products.php" class="btn-premium magnetic">
          Shop Now <i class="fas fa-chevron-right" style="font-size: 0.8rem;"></i>
        </a>
        <a href="#services" class="btn-premium magnetic" style="background: rgba(255,255,255,0.02); border-color: var(--glass-border);">
          Our Services
        </a>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section id="services" class="services-section">
    <div class="container">

      <!-- Section Header & Intro -->
      <div class="text-center mb-5 animate-in">
        <h6 class="svc-label">What We Offer</h6>
        <h2 class="svc-heading">Our <span style="color: var(--primary);">Services</span></h2>
        <div class="svc-divider"></div>
        <p class="svc-intro">
          At SafeSports Hub, we provide a safe, inclusive, and growth-focused environment where both young athletes and adults can develop their talents, improve their skills, and enjoy sports for recreation and personal wellness.
        </p>
        <p class="svc-intro" style="margin-top: 0;">
          Our programs are designed to support talent identification, skill development, coaching, and recreational participation across all age groups.
        </p>
      </div>

      <!-- Two Main Service Pillars -->
      <div class="svc-pillars">

        <!-- Youth Pillar -->
        <div class="svc-pillar glass animate-in">
          <div class="pillar-icon-row">
            <div class="pillar-icon youth"><i class="fas fa-child"></i></div>
            <span class="pillar-tag">Youth Program</span>
          </div>
          <h3 class="pillar-title">Youth Athlete Development</h3>
          <p class="pillar-desc">We are focused on empowering young people through structured sports programs that promote safe participation, talent discovery, nurturing, and long-term development.</p>
          <ul class="pillar-list">
            <li><i class="fas fa-bullseye"></i> Talent identification and assessment</li>
            <li><i class="fas fa-chalkboard-teacher"></i> Professional coaching and mentorship</li>
            <li><i class="fas fa-chart-line"></i> Skills development programs</li>
            <li><i class="fas fa-brain"></i> Critical thinking and concentration building</li>
            <li><i class="fas fa-fist-raised"></i> Confidence and discipline enhancement</li>
            <li><i class="fas fa-trophy"></i> Tournament preparation and competitive exposure</li>
            <li><i class="fas fa-users"></i> Team-building and leadership activities</li>
          </ul>
          <div class="pillar-footer">
            <i class="fas fa-star"></i> Ideal for young athletes aiming to grow their abilities and pursue excellence in sports.
          </div>
        </div>

        <!-- Adult Pillar -->
        <div class="svc-pillar glass animate-in" style="animation-delay: 0.15s;">
          <div class="pillar-icon-row">
            <div class="pillar-icon adult"><i class="fas fa-person-running"></i></div>
            <span class="pillar-tag accent">Adult Program</span>
          </div>
          <h3 class="pillar-title">Adult Leisure &amp; Recreation Training</h3>
          <p class="pillar-desc">For adult sportsmen and women, we offer programs tailored for leisure, fitness, recreation, and personal development.</p>
          <ul class="pillar-list">
            <li><i class="fas fa-volleyball-ball"></i> Recreational sports training</li>
            <li><i class="fas fa-heart-pulse"></i> Fitness and wellness sessions</li>
            <li><i class="fas fa-shoe-prints"></i> Morning runs, jogging, and endurance activities</li>
            <li><i class="fas fa-user-check"></i> One-on-one focused coaching</li>
            <li><i class="fas fa-people-group"></i> Group sports and social games</li>
            <li><i class="fas fa-handshake"></i> Team-building activities</li>
            <li><i class="fas fa-arrow-trend-up"></i> Skill improvement sessions</li>
          </ul>
          <div class="pillar-footer accent">
            <i class="fas fa-star"></i> Perfect for adults looking to stay active, socialize, and enjoy sports in a structured environment.
          </div>
        </div>

      </div>

      <!-- Sports Disciplines -->
      <div class="svc-disciplines animate-in" style="animation-delay: 0.1s;">
        <div class="text-center mb-4">
          <h6 class="svc-label">Wide Range of Activities</h6>
          <h3 class="svc-sub-heading">Sports Disciplines <span style="color: var(--secondary);">Offered</span></h3>
        </div>
        <div class="disciplines-grid">
          <div class="discipline-chip glass"><i class="fas fa-bullseye"></i> Darts</div>
          <div class="discipline-chip glass"><i class="fas fa-chess"></i> Chess</div>
          <div class="discipline-chip glass"><i class="fas fa-font"></i> Scrabble</div>
          <div class="discipline-chip glass"><i class="fas fa-table-tennis-paddle-ball"></i> Badminton</div>
          <div class="discipline-chip glass"><i class="fas fa-campground"></i> Outdoor Team-Building</div>
          <div class="discipline-chip glass"><i class="fas fa-skating"></i> Skating</div>
          <div class="discipline-chip glass"><i class="fas fa-person-running"></i> Running &amp; Jogging</div>
          <div class="discipline-chip glass"><i class="fas fa-circle-dot"></i> Petanque</div>
          <div class="discipline-chip glass"><i class="fas fa-hand-fist"></i> Karate</div>
          <div class="discipline-chip glass"><i class="fas fa-user-ninja"></i> Taekwondo</div>
          <div class="discipline-chip glass"><i class="fas fa-music"></i> Music &amp; Dance</div>
        </div>
      </div>

      <!-- Training & Coaching Support -->
      <div class="svc-training animate-in" style="animation-delay: 0.15s;">
        <div class="row align-items-center">
          <div class="col-lg-5 mb-4 mb-lg-0">
            <h6 class="svc-label">Expert Guidance</h6>
            <h3 class="svc-sub-heading">Training &amp; Coaching <span style="color: var(--accent);">Support</span></h3>
            <p style="color: var(--text-muted); line-height: 1.8; margin-top: 1rem;">Our experienced coaches deliver structured, personalized training designed to unlock potential at every skill level — from beginners to competitive athletes.</p>
          </div>
          <div class="col-lg-7">
            <div class="training-grid">
              <div class="training-item glass">
                <div class="training-icon"><i class="fas fa-medal"></i></div>
                <div>
                  <h5>Professional Coaching</h5>
                  <p>Experienced coaches for all ages and skill levels</p>
                </div>
              </div>
              <div class="training-item glass">
                <div class="training-icon secondary"><i class="fas fa-gamepad"></i></div>
                <div>
                  <h5>Practical Sessions</h5>
                  <p>Hands-on game sessions and real-world practice</p>
                </div>
              </div>
              <div class="training-item glass">
                <div class="training-icon accent"><i class="fas fa-user-tie"></i></div>
                <div>
                  <h5>1-on-1 Coaching</h5>
                  <p>Personalized focus for accelerated improvement</p>
                </div>
              </div>
              <div class="training-item glass">
                <div class="training-icon"><i class="fas fa-magnifying-glass-chart"></i></div>
                <div>
                  <h5>Game Analysis</h5>
                  <p>Strategic game analysis and problem-solving</p>
                </div>
              </div>
              <div class="training-item glass">
                <div class="training-icon secondary"><i class="fas fa-ranking-star"></i></div>
                <div>
                  <h5>Tournament Prep</h5>
                  <p>Competition readiness and performance training</p>
                </div>
              </div>
              <div class="training-item glass">
                <div class="training-icon accent"><i class="fas fa-shield-heart"></i></div>
                <div>
                  <h5>Confidence Building</h5>
                  <p>Discipline, focus, and mental strength development</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Why Choose Us -->
      <div class="svc-why animate-in" style="animation-delay: 0.1s;">
        <div class="text-center mb-4">
          <h3 class="svc-sub-heading">Why Choose <span style="color: var(--primary);">SafeSports Hub</span></h3>
        </div>
        <div class="why-grid">
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-shield-alt"></i></div>
            <span>Safe &amp; inclusive environment</span>
          </div>
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-award"></i></div>
            <span>Professional coaching team</span>
          </div>
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-users"></i></div>
            <span>Programs for youth &amp; adults</span>
          </div>
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-seedling"></i></div>
            <span>Talent growth &amp; recreation focus</span>
          </div>
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-road"></i></div>
            <span>Competitive &amp; leisure pathways</span>
          </div>
          <div class="why-item">
            <div class="why-icon"><i class="fas fa-gem"></i></div>
            <span>Personal development through sport</span>
          </div>
        </div>
      </div>

    </div>
  </section>



  <!-- About Section -->
  <section id="about" class="about-section">
    <div class="container">
      <div class="glass p-5">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="position-relative">
              <img src="assets/images/about.jpg" alt="About Us" class="img-fluid rounded-4 shadow-lg">
              <div class="glass position-absolute bottom-0 start-0 p-4 m-3" style="max-width: 250px;">
                <h4 style="color: var(--primary);">10+ Years</h4>
                <p class="mb-0" style="font-size: 0.9rem;">Of empowering young athletes across the nation.</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6 ps-lg-5">
            <h2 class="mb-4" style="font-size: 2.5rem; font-weight: 800;">About <span style="color: var(--primary);">SafeSportsHub</span></h2>
            <p class="lead mb-4" style="color: var(--text-muted);">Empowering children and youth through sports, health, and leadership training for a brighter future.</p>
            <div class="features-list">
              <div class="d-flex mb-3">
                <i class="fas fa-check-circle mt-1 me-3" style="color: var(--primary);"></i>
                <p class="mb-0"><strong>C.A.F.E Sports Community:</strong> Action Futures Empowerment initiative.</p>
              </div>
              <div class="d-flex mb-3">
                <i class="fas fa-check-circle mt-1 me-3" style="color: var(--accent);"></i>
                <p class="mb-0"><strong>Social Integration:</strong> Breaking barriers and fostering unity.</p>
              </div>
              <div class="d-flex mb-3">
                <i class="fas fa-check-circle mt-1 me-3" style="color: var(--secondary);"></i>
                <p class="mb-0"><strong>Leadership Training:</strong> Shaping tomorrow's leaders through collaboration.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="contact-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="glass p-5">
            <div class="row">
              <div class="col-md-5 mb-5 mb-md-0">
                <h2 class="mb-4" style="font-weight: 800;">Get In <span style="color: var(--primary);">Touch</span></h2>
                <div class="contact-item d-flex mb-4">
                  <div class="icon-box me-3">
                    <i class="fas fa-map-marker-alt fa-lg" style="color: var(--primary);"></i>
                  </div>
                  <p>Ngoingwa Mang'u Road, Jomoko, Thika</p>
                </div>
                <div class="contact-item d-flex mb-4">
                  <div class="icon-box me-3">
                    <i class="fas fa-envelope fa-lg" style="color: var(--accent);"></i>
                  </div>
                  <p>info@safesportshub.com</p>
                </div>
                <div class="contact-item d-flex">
                  <div class="icon-box me-3">
                    <i class="fas fa-phone fa-lg" style="color: var(--secondary);"></i>
                  </div>
                  <p>(+254) 722 616 932</p>
                </div>
              </div>
              <div class="col-md-7">
                <form class="contact-form" action="contact.php" method="POST">
                  <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                  <div class="row">
                    <div class="col-md-6">
                      <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="col-md-6">
                      <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                  </div>
                  <input type="phone" name="phone" placeholder="Phone Number" required>
                  <textarea name="message" rows="5" placeholder="Tell us what you need..." required></textarea>
                  <button type="submit">Send Message <i class="fas fa-paper-plane ms-2"></i></button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="mailto:info@safesportshub.co.ke"><i class="fas fa-envelope"></i></a>
        <a href="https://wa.me/254722616932"><i class="fab fa-whatsapp"></i></a>
      </div>
      <p class="mb-0" style="color: var(--text-muted);">&copy; <?= date('Y') ?> SafeSportsHub. Designed for Excellence.</p>
      <div class="mt-3">
        <a href="admin/login.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.8rem;">
          <i class="fas fa-lock me-1"></i> Staff Portal
        </a>
      </div>
    </div>
  </footer>



  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/scripts.js"></script>
  <script src="assets/js/cart.js"></script>
  <script src="assets/js/animations.js"></script>
</body>
</html>