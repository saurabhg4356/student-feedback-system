<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Feedback System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/why-section.css">
<link rel="stylesheet" href="css/about-section.css">
<link rel="stylesheet" href="css/footer-section.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo-section">
                <img src="images/logo.png" alt="Logo" class="logo">
                <h1>Student Feedback System</h1>
            </div>
            
            <nav class="navigation">
                <ul>
                    <li><a href="index.php" class="nav-btn active">Home</a></li>
                    <li><a href="#abouts" class="nav-btn">About</a></li>
                    <li><a href="registration.php" class="nav-btn">Registration</a></li>
                    <li><a href="login.php" class="nav-btn">Login</a></li>
                </ul>
            </nav>
            
            <div class="settings-section">
                <div class="dropdown">
                    <button class="settings-btn"><i class="fas fa-cog"></i></button>
                    <div class="dropdown-content">
                        <a href="#"><i class="fas fa-user"></i> Account</a>
                        <a href="#"><i class="fas fa-palette"></i> Theme</a>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="content-wrapper">
                <div class="intro-section">
                    <h2>Welcome to Student Feedback System</h2>
                    <p>Our Student Feedback System is designed to bridge the communication gap between students and faculty members. This comprehensive platform allows students to provide valuable feedback about their learning experience, while enabling administrators and faculty to access insights that help improve the quality of education.</p>
                    
                    <p>Key features include:</p>
                    <ul>
                        <li>Secure login system for students and administrators</li>
                        <li>Department-wise organization (IT, CS, AI/ML, Data Science)</li>
                        <li>Year and division-based feedback collection</li>
                        <li>Comprehensive rating system with detailed descriptions</li>
                        <li>Administrative dashboard for feedback analysis</li>
                        <li>Anonymous feedback options for honest opinions</li>
                    </ul>
                    
                    <div class="action-buttons">
                        <a href="login.php" class="btn btn-primary">Get Started</a>
                        <a href="about.php" class="btn btn-secondary">Learn More</a>
                    </div>
                </div>
                
                <div class="image-section">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Students" class="intro-image">
                </div>
            </div>
        </div>
    </main>

    <!-- Why Section -->
<section class="why-section">
    <div class="container">
        <div class="why-content">
            <h2>Instead of your <span class="highlight-blue">grading system</span>, consider your <span class="highlight-orange">feedback system.</span></h2>
            
            <div class="why-questions">
                <div class="question-item">
                    <span class="question-number">1.</span>
                    <p>Why do I value feedback in my classroom?</p>
                </div>
                <div class="question-item">
                    <span class="question-number">2.</span>
                    <p>How do I get meaningful student feedback?</p>
                </div>
                <div class="question-item">
                    <span class="question-number">3.</span>
                    <p>How do my students provide honest feedback?</p>
                </div>
                <div class="question-item">
                    <span class="question-number">4.</span>
                    <p>How do my students and I act on feedback?</p>
                </div>
                <div class="question-item">
                    <span class="question-number">5.</span>
                    <p>What strategies, practices, or tools do I use to facilitate feedback?</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- About Section -->
<section class="about-section" id="abouts">
    <div class="container">
        <div class="about-wrapper">
            <div class="about-text">
                <h2>ONLINE STUDENT FEEDBACK</h2>
                <p>Our comprehensive Student Feedback System provides a secure platform for students to share their learning experiences and help improve educational quality across departments.</p>
                <p>With user-friendly interfaces for both students and administrators, our system enables:</p>
                <ul>
                    <li>Anonymous and secure feedback collection</li>
                    <li>Real-time analytics and reporting</li>
                    <li>Multi-department support (IT, CS, AI/ML, Data Science)</li>
                    <li>Comprehensive teacher evaluation tools</li>
                </ul>
                <a href="registration.php" class="cta-button">GET STARTED</a>
            </div>
            <div class="about-image">
                <div class="survey-mockup">
                    <div class="device-frame">
                        <div class="survey-content">
                            <div class="survey-header">
                                <h3>Teacher Feedback</h3>
                            </div>
                            <div class="survey-items">
                                <div class="survey-item">
                                    <span class="check-mark green">✓</span>
                                    <span>Teaching Quality</span>
                                </div>
                                <div class="survey-item">
                                    <span class="check-mark red">✗</span>
                                    <span>Course Content</span>
                                </div>
                                <div class="survey-item">
                                    <span class="check-mark yellow">?</span>
                                    <span>Class Management</span>
                                </div>
                                <div class="survey-item">
                                    <span class="check-mark green">✓</span>
                                    <span>Student Interaction</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="floating-person">
                        <div class="person-icon">👤</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Footer -->
<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-logo">
                    <div class="logo-icon">📚</div>
                    <h3>Student Feedback System</h3>
                </div>
                <div class="footer-address">
                    <p>Department of Information Technology</p>
                    <p>123 University Campus</p>
                    <p>Education City, State 12345</p>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>ABOUT SYSTEM</h4>
                <ul>
                    <li><a href="about.php">About</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#departments">Departments</a></li>
                    <li><a href="#news">System News</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>STUDENT SERVICES</h4>
                <ul>
                    <li><a href="#help">Help Center</a></li>
                    <li><a href="#login-issues">Login Problems</a></li>
                    <li><a href="#feedback-guide">Feedback Guide</a></li>
                    <li><a href="#contact">Contact Support</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>OTHER PROGRAMS</h4>
                <ul>
                    <li><a href="#academic">Academic Portal</a></li>
                    <li><a href="#student-services">Student Services</a></li>
                    <li><a href="#career">Career Guidance</a></li>
                    <li><a href="#alumni">Alumni Network</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-links">
                <a href="#privacy">PRIVACY AND LEGAL STATEMENTS</a>
                <a href="#accessibility">ACCESSIBILITY</a>
                <a href="#security">STUDENT SAFETY</a>
            </div>
        </div>
    </div>
</footer>


    <!-- <section class="about-section" id="abouts">
  <h2>About the Student Feedback System</h2>
  <div class="about-content">
    <p>
      Our <strong>Student Feedback System</strong> enables educational institutions to gather valuable insights directly from students about their learning experience, teaching quality, and courses. Designed for transparency and improvement, it empowers teachers and administrators to understand strengths and address challenges through actionable feedback.
    </p>
    <ul>
      <li><span class="about-icon">&#9733;</span> <strong>Secure and Confidential Feedback:</strong> Students can safely rate and review teachers without worry.</li>
      <li><span class="about-icon">&#128218;</span> <strong>Multi-Department Support:</strong> Works seamlessly across IT, CS, AI/ML, and Data Science departments.</li>
      <li><span class="about-icon">&#128202;</span> <strong>Interactive Analytics:</strong> Teachers and admins review feedback with smart dashboard tools.</li>
      <li><span class="about-icon">&#128101;</span> <strong>Easy to Use:</strong> Simple login, registration, and rating flows for both students and administrators.</li>
    </ul>
    <blockquote class="about-quote">
      "Empowering students. Elevating teaching. Building better futures, together."
    </blockquote>
  </div>
</section> -->


    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Student Feedback System. All rights reserved.</p>
        </div>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
