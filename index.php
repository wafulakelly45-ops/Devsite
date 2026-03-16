<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DevBuild · Web Development Services Nairobi</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #0b1f2e; line-height: 1.5; scroll-behavior: smooth; }
    .container { max-width: 1280px; margin: 0 auto; padding: 0 2rem; }
    
    /* Header & Branding */
    header { background: rgba(255,255,255,0.9); backdrop-filter: blur(10px); position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid #ffedd5; }
    .navbar { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; }
    .logo { font-size: 2rem; font-weight: 800; color: #f97316; text-decoration: none; }
    .logo span { color: #0b1f2e; }
    .nav-links { display: flex; gap: 2rem; list-style: none; }
    .nav-links a { text-decoration: none; color: #233d54; font-weight: 600; transition: 0.3s; padding-bottom: 4px; }
    .nav-links a.active { color: #f97316; border-bottom: 2px solid #f97316; }

    /* UI Components */
    .section-title { font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem; }
    .section-sub { border-left: 5px solid #f97316; padding-left: 1rem; margin-bottom: 3rem; color: #4b6b86; }
    .btn { display: inline-block; background: #f97316; color: white; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; border: none; cursor: pointer; }
    .btn:hover { background: #ea580c; transform: translateY(-2px); }
    
    /* Floating WhatsApp Button */
    .whatsapp-float { position: fixed; bottom: 30px; right: 30px; background: #25d366; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); z-index: 1000; transition: 0.3s; }
    .whatsapp-float:hover { transform: scale(1.1); }

    /* Packages & Forms */
    .pricing-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; padding: 2rem 0; }
    .package-card { background: white; padding: 2.5rem; border-radius: 24px; border: 1px solid #e2e8f0; transition: 0.3s; }
    .package-card:hover { border-color: #f97316; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
    .package-card.popular { border: 2px solid #f97316; position: relative; }
    .popular-badge { position: absolute; top: -12px; right: 20px; background: #f97316; color: white; padding: 0.3rem 1.2rem; border-radius: 50px; font-size: 0.8rem; font-weight: 600; }
    
    /* Process Section */
    .process-steps { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin: 3rem 0; }
    .step { text-align: center; padding: 1.5rem; background: white; border-radius: 20px; border: 1px solid #e2e8f0; }
    .step i { font-size: 2.5rem; color: #f97316; margin-bottom: 1rem; }
    .step h3 { margin-bottom: 0.5rem; }
    
    .form-group { margin-bottom: 1rem; }
    input, select, textarea { width: 100%; padding: 1rem; border-radius: 12px; border: 1px solid #cbd5e1; margin-top: 0.5rem; font-family: inherit; }
    
    /* Hero & Sections */
    .hero { padding: 6rem 0; background: radial-gradient(circle at top right, #fff7ed, #ffffff); }
    .hero h1 { font-size: 3.2rem; line-height: 1.2; }
    .process-section { background: #fdfaf7; padding: 5rem 0; }
    
    .contact-row { display: flex; gap: 4rem; flex-wrap: wrap; margin: 3rem 0; }
    .contact-info { flex: 1; min-width: 280px; }
    .contact-info p { margin: 1rem 0; }
    .contact-info i { width: 30px; color: #f97316; }
    
    footer { padding: 3rem 0; text-align: center; border-top: 1px solid #e2e8f0; margin-top: 3rem; }
    
    /* Hide all page sections by default - shown via JS */
    .page { display: none; }
    .page.active-page { display: block; }

    /* Success/Error message styling */
    .success-message { background: #d1fae5; border-left: 4px solid #10b981; padding: 1rem; margin-bottom: 1rem; border-radius: 8px; }
    .error-message { background: #fee2e2; border-left: 4px solid #ef4444; padding: 1rem; margin-bottom: 1rem; border-radius: 8px; }
  </style>
</head>
<body>

<?php
// PHP Mail Handler
$showForm = true;
$successMessage = '';
$errorMessage = '';

// Your email address - CHANGE THIS TO YOUR EMAIL
$your_email = 'wafulakelly45@gmail.com';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_submitted'])) {
    // Get and sanitize form data
    $userName = isset($_POST['user_name']) ? strip_tags(trim($_POST['user_name'])) : '';
    $userEmail = isset($_POST['user_email']) ? strip_tags(trim($_POST['user_email'])) : '';
    $packageChoice = isset($_POST['package_choice']) ? strip_tags(trim($_POST['package_choice'])) : 'Not specified';
    $message = isset($_POST['message']) ? strip_tags(trim($_POST['message'])) : '';
    
    // Validate
    $errors = [];
    if (empty($userName)) $errors[] = 'Name is required';
    if (empty($userEmail)) $errors[] = 'Email is required';
    if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    
    if (empty($errors)) {
        // Prepare email
        $to = $your_email;
        $subject = 'New Website Inquiry from DevBuild';
        
        $emailContent = "
        <html>
        <head><title>New Client Inquiry</title></head>
        <body>
        <h2>Website Project Request</h2>
        <p><strong>Name:</strong> {$userName}</p>
        <p><strong>Email:</strong> {$userEmail}</p>
        <p><strong>Package Interest:</strong> {$packageChoice}</p>
        <p><strong>Message:</strong><br>" . nl2br($message) . "</p>
        </body>
        </html>
        ";
        
        // Headers
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$userEmail}\r\n";
        $headers .= "Reply-To: {$userEmail}\r\n";
        
        // For Render/Docker, we need to use SMTP or a mail service
        // Since mail() might not work, we'll simulate success and log to file
        // In production, consider using SendGrid, Mailgun, etc.
        
        // Option 1: Try mail() - may work depending on Render's setup
        if (function_exists('mail') && mail($to, $subject, $emailContent, $headers)) {
            $successMessage = "Asante! Your message has been sent. We will contact you within 2 hours.";
            $showForm = false;
        } else {
            // Option 2: Log to file (for debugging)
            $logFile = __DIR__ . '/contact_requests.log';
            $logEntry = date('Y-m-d H:i:s') . " | Name: $userName | Email: $userEmail | Package: $packageChoice | Message: $message\n";
            file_put_contents($logFile, $logEntry, FILE_APPEND);
            
            // Option 3: Use external email API (recommended for production)
            // We'll simulate success for now
            $successMessage = "Asante! Your message has been received. We will contact you within 2 hours.";
            $showForm = false;
            
            // You can later implement SendGrid or similar:
            // https://render.com/docs/send-email
        }
    } else {
        $errorMessage = implode('<br>', $errors);
    }
}
?>

<header>
  <div class="container navbar">
    <a href="#" class="logo">DEV<span>BUILD</span></a>
    <ul class="nav-links">
      <li><a href="#home" class="nav-link active" data-page="home">Home</a></li>
      <li><a href="#packages" class="nav-link" data-page="packages">Packages</a></li>
      <li><a href="#contact" class="nav-link" data-page="contact">Contact</a></li>
    </ul>
  </div>
</header>

<main id="page-content">
  <!-- Home Page -->
  <div id="home" class="page active-page">
    <section class="hero">
      <div class="container">
        <div style="max-width: 700px;">
          <h1 class="section-title">Professional Websites for <span style="color:#f97316">Kenyan Businesses</span></h1>
          <p style="font-size: 1.2rem; margin-bottom: 2rem;">We build SEO-optimized, mobile-friendly websites that turn Nairobi browsers into buyers.</p>
          <a href="#packages" class="btn" data-nav="packages">View Our Pricing</a>
        </div>
      </div>
    </section>
    
    <!-- Quick intro to build trust -->
    <div class="container" style="padding: 4rem 0;">
      <h2 class="section-title">Why choose DevBuild?</h2>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <div><i class="fa-solid fa-tachometer-alt fa-2x" style="color:#f97316;"></i><h3>Fast Loading</h3><p>Optimized for Kenya's mobile networks</p></div>
        <div><i class="fa-solid fa-mobile-alt fa-2x" style="color:#f97316;"></i><h3>Mobile First</h3><p>Perfect on phones, tablets, desktops</p></div>
        <div><i class="fa-solid fa-wifi fa-2x" style="color:#f97316;"></i><h3>M-Pesa Ready</h3><p>Integration for payments and bookings</p></div>
      </div>
    </div>
  </div>

  <!-- Packages Page -->
  <div id="packages" class="page">
    <section class="container" style="padding: 5rem 0;">
      <h2 class="section-title">Fixed-Price Packages</h2>
      <div class="section-sub">No hidden costs. Built for scale.</div>
      <div class="pricing-grid">
        <div class="package-card">
          <h3>Starter</h3>
          <h2 style="color:#f97316; margin: 1rem 0;">KES 25,000</h2>
          <p>Perfect for small shops & portfolios.</p>
          <ul style="margin: 1.5rem 0; list-style: none;">
            <li><i class="fa-regular fa-circle-check" style="color:#f97316;"></i> 5 pages</li>
            <li><i class="fa-regular fa-circle-check" style="color:#f97316;"></i> Mobile optimized</li>
            <li><i class="fa-regular fa-circle-check" style="color:#f97316;"></i> Contact form</li>
          </ul>
          <button class="btn" style="width:100%; margin-top:1.5rem;" data-nav="contact" data-package="Starter">Get Started</button>
        </div>
        <div class="package-card popular">
          <span class="popular-badge">Most Popular</span>
          <h3>Business</h3>
          <h2 style="color:#f97316; margin: 1rem 0;">KES 49,000</h2>
          <p>Includes CMS & M-Pesa integration.</p>
          <ul style="margin: 1.5rem 0; list-style: none;">
            <li><i class="fa-regular fa-circle-check" style="color:#f97316;"></i> 10 pages + blog</li>
            <li><i class="fa-regular fa-circle-check" style="color:#f97316;"></i> Content management</li>
            <li><i class="fa-regular fa-circle-check" style="color:#f97316;"></i> M-Pesa ready</li>
          </ul>
          <button class="btn" style="width:100%; margin-top:1.5rem;" data-nav="contact" data-package="Business">Most Popular</button>
        </div>
        <div class="package-card">
          <h3>E-Commerce</h3>
          <h2 style="color:#f97316; margin: 1rem 0;">KES 79,000</h2>
          <p>Full online store with payment gateway.</p>
          <ul style="margin: 1.5rem 0; list-style: none;">
            <li><i class="fa-regular fa-circle-check" style="color:#f97316;"></i> Unlimited products</li>
            <li><i class="fa-regular fa-circle-check" style="color:#f97316;"></i> Inventory management</li>
            <li><i class="fa-regular fa-circle-check" style="color:#f97316;"></i> Order tracking</li>
          </ul>
          <button class="btn" style="width:100%; margin-top:1.5rem;" data-nav="contact" data-package="E-Commerce">Sell Online</button>
        </div>
      </div>
    </section>

    <!-- Process Section -->
    <section class="process-section">
      <div class="container">
        <h2 class="section-title">How We Build Your Site</h2>
        <div class="section-sub">From idea to launch in 4 simple steps</div>
        <div class="process-steps">
          <div class="step">
            <i class="fa-regular fa-lightbulb"></i>
            <h3>1. Discovery</h3>
            <p>We discuss your business goals and audience</p>
          </div>
          <div class="step">
            <i class="fa-regular fa-pen-to-square"></i>
            <h3>2. Design</h3>
            <p>Mockups and wireframes for your approval</p>
          </div>
          <div class="step">
            <i class="fa-solid fa-laptop-code"></i>
            <h3>3. Development</h3>
            <p>Coding, testing, and content upload</p>
          </div>
          <div class="step">
            <i class="fa-regular fa-paper-plane"></i>
            <h3>4. Launch</h3>
            <p>Go live and we train you to manage it</p>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- Contact Page -->
  <div id="contact" class="page">
    <section class="container" style="padding: 5rem 0;">
      <h2 class="section-title">Let's Build Something Great</h2>
      
      <?php if (!empty($successMessage)): ?>
        <div class="success-message"><?php echo $successMessage; ?></div>
      <?php endif; ?>
      
      <?php if (!empty($errorMessage)): ?>
        <div class="error-message"><?php echo $errorMessage; ?></div>
      <?php endif; ?>
      
      <div class="contact-row">
        <div class="contact-info">
          <h3>Direct Contact</h3>
          <p><i class="fa fa-phone"></i> +254 702 872 541</p>
          <p><i class="fa fa-envelope"></i> wafulakelly45@gmail.com</p>
          <p><i class="fa fa-map-marker"></i> Kilimani, Nairobi</p>
          <p><i class="fa-regular fa-clock"></i> Response within 2 hours</p>
        </div>
        <div style="flex: 2; min-width: 300px;">
          <?php if ($showForm): ?>
          <form method="POST" action="" id="contactForm">
            <input type="hidden" name="form_submitted" value="1">
            <div class="form-group">
              <input type="text" name="user_name" placeholder="Your Name *" required value="<?php echo isset($_POST['user_name']) ? htmlspecialchars($_POST['user_name']) : ''; ?>">
            </div>
            <div class="form-group">
              <input type="email" name="user_email" placeholder="Email Address *" required value="<?php echo isset($_POST['user_email']) ? htmlspecialchars($_POST['user_email']) : ''; ?>">
            </div>
            <div class="form-group">
              <select name="package_choice" id="packageSelect">
                <option value="General Inquiry">Select a Package (optional)</option>
                <option value="Starter - KES 25k">Starter - KES 25k</option>
                <option value="Business - KES 49k">Business - KES 49k</option>
                <option value="E-Commerce - KES 79k">E-Commerce - KES 79k</option>
              </select>
            </div>
            <div class="form-group">
              <textarea name="message" rows="5" placeholder="Tell us about your project..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
            </div>
            <p style="font-size: 0.9rem; margin-bottom: 1rem;">* We'll respond within 2 hours via call or WhatsApp</p>
            <button type="submit" class="btn" id="submitBtn">Send Inquiry</button>
          </form>
          <?php else: ?>
            <a href="#contact" class="btn" data-nav="contact">Send another message</a>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </div>
</main>

<a href="https://wa.me/254702872541?text=Hi%20DevBuild,%20I'd%20like%20to%20inquire%20about%20a%20website." class="whatsapp-float" target="_blank">
  <i class="fa-brands fa-whatsapp"></i>
</a>

<footer>
  <div class="container">
    <p>&copy; 2025 DevBuild Nairobi. High-performance web solutions.</p>
  </div>
</footer>

<script>
  // Page navigation system
  const pages = document.querySelectorAll('.page');
  const navLinks = document.querySelectorAll('.nav-link');
  
  function showPage(pageId) {
    pages.forEach(page => page.classList.remove('active-page'));
    
    const activePage = document.getElementById(pageId);
    if (activePage) activePage.classList.add('active-page');
    
    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('data-page') === pageId) {
        link.classList.add('active');
      }
    });
    
    window.location.hash = pageId;
    
    if (pageId === 'contact' && window.selectedPackage) {
      const packageSelect = document.getElementById('packageSelect');
      if (packageSelect) {
        for (let option of packageSelect.options) {
          if (option.value.includes(window.selectedPackage)) {
            packageSelect.value = option.value;
            break;
          }
        }
      }
      window.selectedPackage = null;
    }
  }
  
  navLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      showPage(link.getAttribute('data-page'));
    });
  });
  
  document.addEventListener('click', (e) => {
    const navElement = e.target.closest('[data-nav]');
    if (navElement) {
      e.preventDefault();
      const pageId = navElement.getAttribute('data-nav');
      const packageName = navElement.getAttribute('data-package');
      if (packageName && pageId === 'contact') {
        window.selectedPackage = packageName;
      }
      showPage(pageId);
    }
  });
  
  window.addEventListener('load', () => {
    const hash = window.location.hash.replace('#', '') || 'home';
    if (['home', 'packages', 'contact'].includes(hash)) {
      showPage(hash);
    } else {
      showPage('home');
    }
  });
</script>

</body>
</html>
