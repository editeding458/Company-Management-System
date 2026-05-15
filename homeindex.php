<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Management System</title>
    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="css/fontawesome.css">

    <link rel="stylesheet" href="css/all.min.css">
</head>
    <header class="header">
        <div class="container">
            <div class="logo">CMS</div>
            
            <nav class="navbar" id="navbar">
                <ul class="nav-links">
                    <li><b><a href="#home"><b>Home</b></a></b></li>
                    <li><b><a href="#features"><b>Features</b></a></b></li>
                    <li><b><a href="#contact"><b>Contact</b></a></b></li>
                    <li><b><a href="#about"><b>About</b></a></b></li>
                </ul>
            </nav>

            <div class="header-actions">
                <a href="admin/admin_login.php" class="admin-icon" title="Admin Login">
                    <i class="fas fa-user-shield"></i>
                </a>
                <button class="theme-toggle" id="theme-toggle" title="Toggle Theme">
                    <i class="fas fa-moon" id="theme-icon"></i>
                </button>
                <button class="menu-toggle" id="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-slideshow">
            <!-- Slide 1 -->
            <div class="hero-slide active" style="background-image: url(img/img1.avif);"></div>
            <!-- Slide 2 -->
            <div class="hero-slide" style="background-image: url(img/img2.avif);"></div>
            <!-- Slide 3 -->
            <div class="hero-slide" style="background-image: url(img/img3.avif);"></div>
            <!-- Slide 4 -->
            <div class="hero-slide" style="background-image: url(img/img4.avif);"></div>
            <!-- Slide 5 -->
            <div class="hero-slide" style="background-image: url(img/img5.avif);"></div>
            
            <div class="hero-overlay"></div>
            
            <div class="hero-content">
                <h1>Company Management System</h1>
                <p>Streamline your business operations with our comprehensive management solution</p>
                <a href="#features" class="btn primary">Explore Features</a>
            </div>
        </div>
    </section>

    <!-- Core Features Section -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-header">
                <h2>Core Features</h2>
                <p><b>Everything you need to manage your company efficiently</b></p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3>Task Management</h3>
                    <p>Create, assign, and track tasks with deadlines and priorities for your team members.</p>
                    <a href="employee/Task Management System/employee_login.php" class="feature-link"><b>Access Task→</b></a>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Salary Management</h3>
                    <p>Automate payroll processing, deductions, bonuses, and generate payslips effortlessly.</p>
                    <a href="employee/Salary Management System/employee_login.php" class="feature-link"><b>Access Salary → </b></a>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3>Attendance Management</h3>
                    <p>Track employee attendance, leaves, and working hours with our intuitive system.</p>
                    <a href="employee/Attendance Management System/employee_login.php" class="feature-link"><b>Access Attendance → </b></a>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Leaves Management</h3>
                    <p>Efficient leave tracking  Automated for seamless workforce management.</p>
                    <a href="employee/Leaves Management System/employee_login.php" class="feature-link"><b>Access Leaves → </b></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->    
 <section id="contact" class="contact">
    <div class="container">
        <div class="section-header">
            <h2>Contact Us</h2>
            <p><b>Get in touch with our team for any inquiries or support</b></p>
        </div>
        
        <?php if (isset($_GET['contact_success'])): ?>
            <div class="contact-success">
                <?php echo htmlspecialchars($_GET['contact_success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['contact_error'])): ?>
            <div class="contact-error">
                <?php echo htmlspecialchars($_GET['contact_error']); ?>
            </div>
        <?php endif; ?>
        
        <div class="contact-content">
            <div class="contact-info">
                <div class="info-item">
                    <a href="https://www.google.com/maps/place/PVM+Computer+
        Science+College+Keshod/@21.2844047,70.2481037,311m/data=!3m1!
        1e3!4m6!3m5!1s0x3bfd51c1a044a10f:0xe5fda820639d2d32!8m2!3d21.2837265!4d70.
        2495274!16s%2Fg%2F11t614y_25?entry=ttu&g_ep
        =EgoyMDI1MDcxNi4wIKXMDSoASAFQAw%3D%3D" target="_blank" >
                    <i class="fas fa-map-marker-alt"></i>
                </a>
                    <div>
                        <h4>Location</h4>
                        <p>Gujrat, Junagadh, Keshod, PVM College</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p>info@cms.com</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Phone</h4>
                        <p>+91 1234567891</p>
                        <p>+91 1234567891</p>
                        <p>+91 1234567891</p>

                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <form action="admin/save_contact.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="subject" placeholder="Subject" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="btn primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

        <!-- About Section -->
        <section class="cta">
            <div class="container">
                <h2><b>About Our CMS  Management</b></h2>
                <p>The Company Management System (CMS) is a comprehensive digital solution designed to streamline business operations
                     and enhance organizational efficiency.
                      Our platform integrates essential management tools including task tracking,
                       attendance monitoring,
                     leave management, and payroll processing in one centralized system</p>
                <a href="#home" class="btn primary">Get Started for Free</a>
            </div>
        </section>
    </section>

    <!-- Footer Section -->
    <footer class="footer"  id="about">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3>CMS</h3>
                    <p><b>Empowering businesses with smart management solutions since 2025.</b></p>
                     <div class="social-links">
                        <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/i/flow/login?lang=en"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/login"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.instagram.com/accounts/login/?hl=en"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#home"><b>Home</b></a></li>
                        <li><a href="#features"><b>Features</b></a></li>
                        <li><a href="#contact"><b>Contact</b></a></li>
                         <li><a href="#about"><b>About</b></a></li>
                    </ul>
                </div>

                <div class="footer-links"> 
                    <h4>Features</h4>
                    <ul>
                        <li><a href="employee/Task Management System/employee_login.php"><b>Task Management</b></a></li>
                        <li><a href="employee/Salary Management System/employee_login.php"><b>Salary Management</b></a></li>
                        <li><a href="employee/Attendance Management System/employee_login.php"><b>Attendance Tracking</b></a></li>
                        <li><a href="employee/Leaves Management System/employee_login.php"><b>Leaves Management</b></a></li>
                    </ul>
                </div>

              <div class="footer-contact">
    <h4>Contact Us</h4>
    <p><i class="fas fa-envelope"></i><b> DJN devlopar.com</b></p>
    <p><i class="fas fa-phone"></i> <b>+91 9574928178</b></p>
    <p>
        <a href="https://www.google.com/maps/place/PVM+Computer+
        Science+College+Keshod/@21.2844047,70.2481037,311m/data=!3m1!
        1e3!4m6!3m5!1s0x3bfd51c1a044a10f:0xe5fda820639d2d32!8m2!3d21.2837265!4d70.
        2495274!16s%2Fg%2F11t614y_25?entry=ttu&g_ep
        =EgoyMDI1MDcxNi4wIKXMDSoASAFQAw%3D%3D" target="_blank" >
            <i class="fas fa-map-marker-alt"></i><b>Gujrat, Junagadh, Keshod, PVM College</b>
        </a>
    </p>
</div>
            <div class="footer-bottom">
                <h>&copy; 2025 Company Management System Devlopar BY <p><b>Ankola Nandan M.</b></p> <p><b>Bhendarada Jaydeep R.</b></p> <p><b>Vaishnav Dhruv R.</b></p></p> All rights reserved.
            </div>
        </div>
    </footer>
    <script>
    // Prevent back navigation after logout
    history.pushState(null, null, document.URL);
    window.addEventListener('popstate', function() {
        history.pushState(null, null, document.URL);
    });
</script>
    <script src="js/script.js"></script>
</body>
</html>