<?php
require_once 'config/db.php';
$db = Database::getInstance();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MQS-ATT - MU'assasah Qur'anic School's dedicated attendance management system for efficient student tracking and teacher management">
    <meta name="keywords" content="MQS, Mu'assasah Qur'anic School, attendance, student tracking, Damaturu, Yobe State">
    <meta name="author" content="MQS-ATT">
    <meta property="og:title" content="MQS-ATT | MU'assasah Qur'anic School Attendance System">
    <meta property="og:image" content="assets/images/badge.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="MQS-ATT | MU'assasah Qur'anic School Attendance System">
    <meta name="twitter:description" content="Internal attendance management system for MQS">
    <link rel="canonical" href="<?php echo 'https://' . ($_SERVER['HTTP_HOST'] ?? 'mqsatt.42web.io') . ($_SERVER['REQUEST_URI'] ?? '/'); ?>">
    <title>MQS-ATT | Primary School Attendance System</title>
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/landingpage.css" rel="stylesheet">
</head>
<body class="loading">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3" href="index.php">
                <img src="assets/images/badge.jpg" 
                     alt="School Logo" 
                     class="navbar-logo"
                     width="48" height="48"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                
                <i class="fas fa-school-circle-check fs-4 text-primary d-none align-items-center justify-content-center" 
                   id="logo-fallback" 
                   style="width:48px;height:48px;background:#eff6ff;border-radius:10px;"></i>
                
                <span class="fw-semibold text-dark">MQS-ATT</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a class="btn btn-primary btn-sm px-4 py-2 rounded-pill fw-semibold shadow-sm" href="login.php">
                            <i class="fas fa-user-shield me-1"></i>MQS Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <div class="hero-badge mb-3">
                            <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill">
                                <i class="fas fa-graduation-cap me-1"></i>Qur'anic School of Excellence
                            </span>
                        </div>
                        <h1 class="display-5 fw-bold mb-4 text-dark">
                            Welcome to MQS-ATT
                        </h1>
                        <p class="lead text-secondary mb-4 fs-5">
                            MU'assasah Qur'anic School's dedicated attendance management system. Track student attendance, manage classes, and generate reports with ease.
                        </p>
                        <div class="hero-stats d-flex flex-wrap gap-4 mb-4">
                            <div class="stat-item">
                                <div class="stat-number text-primary fw-bold fs-4">1500+</div>
                                <div class="stat-label text-muted small">Students Enrolled</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number text-success fw-bold fs-4">67+</div>
                                <div class="stat-label text-muted small">Dedicated Teachers</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number text-info fw-bold fs-4">25+</div>
                                <div class="stat-label text-muted small">Active Classes</div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="teacher/login.php" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-lg">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Teacher Portal
                            </a>
                            <a href="login.php" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill">
                                <i class="fas fa-user-shield me-2"></i>Admin Access
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image-wrapper text-center text-lg-end position-relative">
                        <div class="hero-image-bg"></div>
                        <img src="assets/images/student.png" 
                             alt="Students learning in classroom" 
                             class="hero-image img-fluid rounded-4 shadow-lg"
                             style="max-width: 100%; height: auto;">
                        <div class="hero-floating-card">
                            <div class="card bg-white border-0 shadow-sm p-3 rounded-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar bg-success rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                                        <i class="fas fa-check text-white"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold small">Attendance Marked</div>
                                        <div class="text-muted small">Class Rauda-3A - Today</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section bg-primary py-5">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-icon mb-2">
                            <i class="fas fa-users text-white fs-2"></i>
                        </div>
                        <div class="stat-value text-white fw-bold fs-3 mb-1">1500+</div>
                        <div class="stat-label text-white-50">MQS Students</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-icon mb-2">
                            <i class="fas fa-chalkboard-teacher text-white fs-2"></i>
                        </div>
                        <div class="stat-value text-white fw-bold fs-3 mb-1">67+</div>
                        <div class="stat-label text-white-50">MQS Teachers</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-icon mb-2">
                            <i class="fas fa-school text-white fs-2"></i>
                        </div>
                        <div class="stat-value text-white fw-bold fs-3 mb-1">25+</div>
                        <div class="stat-label text-white-50">MQS Classes</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card">
                        <div class="stat-icon mb-2">
                            <i class="fas fa-calendar-check text-white fs-2"></i>
                        </div>
                        <div class="stat-value text-white fw-bold fs-3 mb-1">100%</div>
                        <div class="stat-label text-white-50">Attendance Rate</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section bg-light" id="features">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="fw-bold mb-3">MQS-ATT Features</h2>
                <p class="text-secondary mb-0 fs-5">Custom-built attendance management system designed specifically for MU'assasah Qur'anic School</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100 p-4 rounded-4 border bg-white">
                        <div class="feature-icon-wrapper bg-primary bg-opacity-10 mb-4">
                            <i class="fas fa-clock feature-icon text-primary fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-3">Real-Time Tracking</h5>
                        <p class="text-secondary mb-0">Instant attendance marking with automatic timestamps. Never lose track of student presence again.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100 p-4 rounded-4 border bg-white">
                        <div class="feature-icon-wrapper bg-success bg-opacity-10 mb-4">
                            <i class="fas fa-chart-bar feature-icon text-success fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-3">Advanced Analytics</h5>
                        <p class="text-secondary mb-0">Generate detailed reports with attendance patterns, trends, and insights for better decision making.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100 p-4 rounded-4 border bg-white">
                        <div class="feature-icon-wrapper bg-info bg-opacity-10 mb-4">
                            <i class="fas fa-mobile-alt feature-icon text-info fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-3">Mobile Friendly</h5>
                        <p class="text-secondary mb-0">Access the system from any device. Perfect for teachers on the go and administrators working remotely.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100 p-4 rounded-4 border bg-white">
                        <div class="feature-icon-wrapper bg-warning bg-opacity-10 mb-4">
                            <i class="fas fa-shield-alt feature-icon text-warning fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-3">Secure & Reliable</h5>
                        <p class="text-secondary mb-0">Bank-level security with role-based access control. Your student data is always protected.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100 p-4 rounded-4 border bg-white">
                        <div class="feature-icon-wrapper bg-danger bg-opacity-10 mb-4">
                            <i class="fas fa-file-pdf feature-icon text-danger fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-3">PDF Reports</h5>
                        <p class="text-secondary mb-0">Export professional attendance reports in PDF format for Teachers, administrators, and records.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100 p-4 rounded-4 border bg-white">
                        <div class="feature-icon-wrapper bg-secondary bg-opacity-10 mb-4">
                            <i class="fas fa-user-friends feature-icon text-secondary fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-3">Multi-User Support</h5>
                        <p class="text-secondary mb-0">Separate portals for teachers, and administrators with appropriate access levels.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section" id="about">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">About MQS-ATT</h2>
                    <p class="text-secondary mb-4">
                        MQS-ATT is a custom-built attendance management system specifically designed for MU'assasah Qur'anic School in Damaturu, Yobe State. It streamlines our daily attendance tracking and reporting processes.
                    </p>
                    <ul class="list-unstyled space-y-3">
                        <li class="d-flex align-items-start gap-3">
                            <i class="fas fa-circle-check text-success mt-1"></i>
                            <span><strong>Tailored for MQS</strong> — Built specifically for our school's unique needs and workflow</span>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="fas fa-circle-check text-success mt-1"></i>
                            <span><strong>Teacher-focused</strong> — Easy-to-use interface designed with input from our teaching staff</span>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="fas fa-circle-check text-success mt-1"></i>
                            <span><strong>Instant reports</strong> — Generate attendance reports for Teachers and administrators instantly</span>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="fas fa-circle-check text-success mt-1"></i>
                            <span><strong>Secure & private</strong> — All student data is securely stored and protected within our school network</span>
                        </li>
                    </ul>
                    <div class="mt-4 p-3 bg-light rounded-4 border">
                        <p class="mb-0 small text-muted">
                            <i class="fas fa-mosque text-primary me-2"></i>
                            <strong>MU'assasah Qur'anic School, Damaturu</strong> — Serving the educational needs of DTR, Yobe State since 2012.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-visual bg-light rounded-4 p-4 border">
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="feature-mini p-3 bg-white rounded-3 text-center border h-100 transition-hover">
                                    <i class="fas fa-users text-primary fs-4 mb-2 d-block"></i>
                                    <small class="fw-medium">Class Management</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-mini p-3 bg-white rounded-3 text-center border h-100 transition-hover">
                                    <i class="fas fa-list-check text-success fs-4 mb-2 d-block"></i>
                                    <small class="fw-medium">Daily Registers</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-mini p-3 bg-white rounded-3 text-center border h-100 transition-hover">
                                    <i class="fas fa-file-pdf text-danger fs-4 mb-2 d-block"></i>
                                    <small class="fw-medium">Termly Reports</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-mini p-3 bg-white rounded-3 text-center border h-100 transition-hover">
                                    <i class="fas fa-user-check text-info fs-4 mb-2 d-block"></i>
                                    <small class="fw-medium">Teacher Portal</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section bg-white py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="fw-bold mb-3">What MQS Staff Says</h2>
                <p class="text-secondary mb-0 fs-5">Feedback from our teachers and administrators using MQS-ATT</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card bg-light p-4 rounded-4 border h-100">
                        <div class="testimonial-content mb-3">
                            <p class="text-secondary mb-3 fst-italic">
                                "MQS-ATT has made attendance taking so much easier for our classes. The system is perfectly suited to our school's needs and saves us valuable teaching time."
                            </p>
                        </div>
                        <div class="testimonial-author d-flex align-items-center gap-3">
                            <div class="author-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:48px;height:48px;">
                               Y
                            </div>
                            <div>
                                <div class="fw-semibold">Uztaz Yusuf M. Abba</div>
                                <div class="text-muted small">HHeadmaster Sabon Pegi Branch</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card bg-light p-4 rounded-4 border h-100">
                        <div class="testimonial-content mb-3">
                            <p class="text-secondary mb-3 fst-italic">
                                "As head teacher, I can now monitor attendance across all classes instantly. MQS-ATT gives us the insights we need to support our students better."
                            </p>
                        </div>
                        <div class="testimonial-author d-flex align-items-center gap-3">
                            <div class="author-avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:48px;height:48px;">
                                A
                            </div>
                            <div>
                                <div class="fw-semibold">Uztaz Aliyu M. Jajere</div>
                                <div class="text-muted small">Primary-2 Teacher</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card bg-light p-4 rounded-4 border h-100">
                        <div class="testimonial-content mb-3">
                            <p class="text-secondary mb-3 fst-italic">
                                "The admin portal makes it easy to manage teachers, classes, and generate comprehensive reports. MQS-ATT is exactly what our school needed."
                            </p>
                        </div>
                        <div class="testimonial-author d-flex align-items-center gap-3">
                            <div class="author-avatar bg-info text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:48px;height:48px;">
                                A
                            </div>
                            <div>
                                <div class="fw-semibold">Mal. Ahmad Babayo</div>
                                <div class="text-muted small">School Administrator</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-white py-4">
        <div class="container py-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <img src="assets/images/badge.jpg" alt="Logo" width="32" height="32" class="rounded-2" onerror="this.style.display='none'" style="background: rgba(255,255,255,0.1);">
                    <div>
                        <p class="mb-0 text-white fw-medium">MQS-ATT</p>
                        <p class="mb-0 text-white-50 small">MU'assasah Qur'anic School, Damaturu, Yobe state</p>
                    </div>
                </div>
                <div class="text-center text-md-start">
                    <div class="social-links d-flex justify-content-center justify-content-md-start gap-3 mb-2">
                        <a href="#" class="social-icon" target="_blank" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon" target="_blank" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="social-icon" target="_blank" aria-label="Twitter">
                            <i class="fab fa-x-twitter"></i>
                        </a>
                    </div>
                    <p class="mb-0 text-white-50 small">
                        &copy; 2026 MQS-ATT. All rights reserved. Powered by Buniox tech solutions</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
    
    <!-- Logo Fallback Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const logoImg = document.querySelector('.navbar-logo');
            const fallbackIcon = document.getElementById('logo-fallback');
            
            if (logoImg && !logoImg.complete) {
                logoImg.onerror = function() {
                    this.style.display = 'none';
                    if (fallbackIcon) fallbackIcon.style.display = 'flex';
                };
            }
            
            // Remove loading class for smooth animation
            document.body.classList.remove('loading');
        });
    </script>
</body>
</html>