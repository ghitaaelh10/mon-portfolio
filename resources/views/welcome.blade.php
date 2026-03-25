<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ghita Portfolio | Full Stack Developer</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            /* Palette professionnelle avec touche girly */
            --primary: #c97a9d;
            --primary-light: #f4e6ef;
            --secondary: #9b89b3;
            --dark: #4a4a6a;
            --light: #faf7f9;
            --white: #ffffff;
            --shadow: 0 4px 20px rgba(155, 137, 179, 0.15);
            --shadow-hover: 0 8px 30px rgba(201, 122, 157, 0.25);
            --radius: 16px;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--light);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
            color: var(--dark);
            font-weight: 600;
        }
        
        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: var(--shadow);
            padding: 1rem 0;
            transition: var(--transition);
        }
        
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--primary) !important;
            font-weight: 600;
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--dark) !important;
            margin: 0 5px;
            padding: 8px 16px !important;
            border-radius: 25px;
            transition: var(--transition);
        }
        
        .nav-link:hover, .nav-link.active {
            background: var(--primary-light);
            color: var(--primary) !important;
        }
        
        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, var(--white) 0%, var(--primary-light) 100%);
            padding: 2rem 0;
            text-align: center;
        }
        
        .hero-title {
            font-size: 2.8rem;
            margin-bottom: 1rem;
        }
        
        .hero-title span {
            color: var(--primary);
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: var(--secondary);
            margin-bottom: 2rem;
            font-weight: 300;
        }
        
        .btn-primary-custom {
            background: var(--primary);
            color: white;
            padding: 12px 35px;
            border-radius: 30px;
            font-weight: 500;
            border: none;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary-custom:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
            color: white;
        }
        
        /* Sections */
        section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: var(--primary);
            border-radius: 2px;
        }
        
        /* About Card */
        .about-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 2rem;
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
        }
        
        .about-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        .profile-img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary-light);
            margin-bottom: 1.5rem;
            transition: var(--transition);
        }
        
        .profile-img:hover {
            border-color: var(--primary);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
            text-align: left;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
        }
        
        .info-item i {
            color: var(--primary);
            width: 20px;
        }
        
        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 25px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 10px;
            height: calc(100% - 10px);
            width: 2px;
            background: var(--primary);
            opacity: 0.3;
        }
        
        .timeline-item {
            position: relative;
            padding: 20px;
            margin-bottom: 20px;
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border-left: 3px solid var(--primary);
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -31px;
            top: 22px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--primary);
            border: 3px solid var(--white);
        }
        
        .timeline-date {
            display: inline-block;
            background: var(--primary-light);
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        /* Projects */
        .project-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
        }
        
        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        .project-icon {
            height: 140px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 2.5rem;
        }
        
        .project-body {
            padding: 1.5rem;
        }
        
        .project-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 12px;
        }
        
        .project-tag {
            background: var(--primary-light);
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        /* Contact */
        .contact-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 2.5rem;
            box-shadow: var(--shadow);
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .contact-item {
            margin: 1.5rem 0;
        }
        
        .contact-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            color: var(--primary);
            font-size: 1.4rem;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 2rem;
        }
        
        .social-link {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.2rem;
            transition: var(--transition);
            text-decoration: none;
        }
        
        .social-link:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }
        
        /* Bubble Modal - Simple & Clean */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(74, 74, 106, 0.5);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }
        
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-bubble {
            background: var(--white);
            border-radius: var(--radius);
            width: 100%;
            max-width: 650px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            transform: scale(0.95);
            transition: transform 0.3s ease;
        }
        
        .modal-overlay.active .modal-bubble {
            transform: scale(1);
        }
        
        .modal-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--primary-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            background: var(--white);
            z-index: 1;
        }
        
        .modal-title {
            font-size: 1.4rem;
            color: var(--primary);
            margin: 0;
        }
        
        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--dark);
            cursor: pointer;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        
        .modal-close:hover {
            background: var(--primary-light);
            color: var(--primary);
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 1.5rem 0;
            font-size: 0.9rem;
        }
        
        footer a {
            color: var(--primary-light);
            text-decoration: none;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.3rem;
            }
            .hero-subtitle {
                font-size: 1.15rem;
            }
        }
        
        @media (max-width: 768px) {
            .navbar {
                padding: 0.8rem 0;
            }
            
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .nav-link {
                font-size: 0.9rem;
                padding: 6px 12px !important;
                margin: 2px;
            }
            
            .hero {
                min-height: auto;
                padding: 4rem 0;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            section {
                padding: 60px 0;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .about-card, .contact-card {
                padding: 1.5rem;
            }
            
            .profile-img {
                width: 150px;
                height: 150px;
            }
            
            .timeline {
                padding-left: 20px;
            }
            
            .timeline-item {
                padding: 15px;
            }
            
            .modal-bubble {
                max-height: 90vh;
                margin: 0.5rem;
            }
            
            .modal-header {
                padding: 1rem;
            }
            
            .modal-title {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 480px) {
            .hero-title {
                font-size: 1.8rem;
            }
            
            .btn-primary-custom {
                padding: 10px 28px;
                font-size: 0.95rem;
            }
            
            .section-title {
                font-size: 1.6rem;
            }
            
            .project-icon {
                height: 120px;
                font-size: 2rem;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
        
        /* Hide scrollbar for modal but keep functionality */
        .modal-bubble::-webkit-scrollbar {
            width: 6px;
        }
        
        .modal-bubble::-webkit-scrollbar-track {
            background: var(--light);
        }
        
        .modal-bubble::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 3px;
        }
        
        /* Utility */
        .text-primary { color: var(--primary) !important; }
        .bg-primary-light { background: var(--primary-light) !important; }
        .fw-medium { font-weight: 500 !important; }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">Ghita.dev</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#" data-modal="about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" data-modal="education">Education</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" data-modal="projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" data-modal="contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="hero-title">Hello, I'm <span>EL HAJLI Ghita</span></h1>
                    <p class="hero-subtitle">Full Stack Developer • UI/UX Enthusiast • Problem Solver</p>
                    <a href="#" class="btn-primary-custom" id="viewProjectsBtn">
                        <i class="fas fa-briefcase me-2"></i>View My Work
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- About Section (SEO Fallback) -->
    <section id="about">
        <div class="container">
            <h2 class="section-title">About Me</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="about-card">
                        <img src="{{asset('images/ME_PRO - Co.png')}}" alt="Ghita" class="profile-img">
                        <h4 class="mb-3">EL HAJLI Ghita</h4>
                        <p class="text-muted mb-4">Full Stack Developer based in Dakhla, Morocco</p>
                        <p>Full Stack Developer skilled in Laravel, PHP, MySQL, and modern frontend technologies. I deliver scalable, maintainable web applications with a focus on clean code, performance, and seamless user experiences.</p>
                        
                        <div class="info-grid">
                            <div class="info-item"><i class="fas fa-user"></i> <span>EL HAJLI Ghita</span></div>
                            <div class="info-item"><i class="fas fa-birthday-cake"></i> <span>22yo.</span></div>
                            <div class="info-item"><i class="fas fa-map-marker-alt"></i> <span>Dakhla, Morocco</span></div>
                            <div class="info-item"><i class="fas fa-envelope"></i> <span>Ritaelhajli9@gmail.com</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section id="education" class="bg-white">
        <div class="container">
            <h2 class="section-title">Education</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="timeline">
                        <div class="timeline-item">
                            <span class="timeline-date">2025 - 2026</span>
                            <h5>Bachelor in Embedded Computer Systems</h5>
                            <p class="text-muted small mb-2">University of Technology <i>Dakhla</i></p>
                            <p class="mb-0">Studying embedded programming, microcontrollers, IoT systems, and system architecture.</p>
                        </div>
                        <div class="timeline-item">
                            <span class="timeline-date">2023 - 2025</span>
                            <h5>Full Stack Web Development Diploma</h5>
                            <p class="text-muted small mb-2">ISTA</p>
                            <p class="mb-0">Developed skills in HTML, CSS, JavaScript, PHP, and database management for full-stack applications.</p>
                        </div>
                        <div class="timeline-item">
                            <span class="timeline-date">2021 - 2023</span>
                            <h5>BTS in Computer Systems Development</h5>
                            <p class="text-muted small mb-2">BTS</p>
                            <p class="mb-0">Foundation in programming, software development, algorithmic thinking, and system analysis.</p>
                        </div>
                        <div class="timeline-item">
                            <span class="timeline-date">2020 - 2021</span>
                            <h5>Baccalaureate in Physical Sciences</h5>
                            <p class="text-muted small mb-2">Lycée Mohammed 6</p>
                            <p class="mb-0">Developed strong analytical and problem-solving skills through mathematics and physics.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects">
        <div class="container">
            <h2 class="section-title">My Projects</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="project-body">
                            <h5 class="mb-2">Perfume Platform</h5>
                            <p class="text-muted small mb-3">Full-stack shopping application with payment integration and admin dashboard.</p>
                            <div class="project-tags">
                                <span class="project-tag">Laravel</span>
                                <span class="project-tag">JavaScript</span>
                                <span class="project-tag">Bootstrap</span>
                                <span class="project-tag">MySQL</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="project-card">
                        <div class="project-icon" style="background: #e8e0f0; color: var(--secondary);">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="project-body">
                            <h5 class="mb-2">School Management System</h5>
                            <p class="text-muted small mb-3">A Complete platform for managing students, teachers, timetables, grades, and payments in real time.</p>
                            <div class="project-tags">
                                <span class="project-tag">Laravel</span>
                                <span class="project-tag">MySQL</span>
                                <span class="project-tag">Bootstrap</span>
                                <span class="project-tag">Ajax</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="project-card">
                        <div class="project-icon" style="background: #ffe8f0; color: #d97a9d;">
                            <i class="fas fa-palette"></i>
                        </div>
                        <div class="project-body">
                            <h5 class="mb-2">Portfolio Theme</h5>
                            <p class="text-muted small mb-3">Clean, responsive HTML/CSS portfolio template for creative professionals.</p>
                            <div class="project-tags">
                                <span class="project-tag">HTML5</span>
                                <span class="project-tag">Laravel</span>
                                <span class="project-tag">Bootstrap</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="bg-white">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-card">
                        <p class="mb-4">Available for freelance work and full-time opportunities. Let's collaborate!</p>
                        
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <h6 class="mb-1">Email</h6>
                            <p class="text-muted mb-0">Ritaelhajli9@gmail.com</p>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <h6 class="mb-1">Phone</h6>
                            <p class="text-muted mb-0">+212 783 983 334</p>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <h6 class="mb-1">Location</h6>
                            <p class="text-muted mb-0">Dakhla, Morocco</p>
                        </div>
                        
                        <div class="social-links">
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="mb-0">© 2025 Ghita Portfolio. Made with <i class="fas fa-heart text-danger"></i> in Morocco.</p>
        </div>
    </footer>

    <!-- Modal Overlay -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-bubble">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Title</h5>
                <button class="modal-close" id="modalClose"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- Content will be injected here -->
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Modal content data
        const modalContents = {
            about: {
                title: '✨ About Me',
                content: `
                    <div class="text-center mb-4">
                        <img src="{{asset('images/ME_PRO - Co.png')}}" alt="Ghita" class="profile-img" style="width:140px;height:140px;">
                        <h5 class="mt-3 mb-1">EL HAJLI Ghita</h5>
                        <p class="text-muted small">Full Stack Developer</p>
                    </div>
                    <p class="mb-4">Hello! I'm a passionate Full Stack Developer who loves creating beautiful, functional web experiences. I specialize in building complete solutions using modern technologies.</p>
                    <div class="info-grid mb-4">
                        <div class="info-item"><i class="fas fa-user"></i> <span>EL HAJLI Ghita</span></div>
                        <div class="info-item"><i class="fas fa-birthday-cake"></i> <span>22yo.</span></div>
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i> <span>Dakhla, Morocco</span></div>
                        <div class="info-item"><i class="fas fa-envelope"></i> <span>Ritaelhajli9@gmail.com</span></div>
                    </div>
                    <p class="small text-muted">I enjoy working with HTML, CSS, JavaScript, PHP, and Laravel to create efficient and scalable applications. Always learning, always growing! 🌸</p>
                `
            },
            education: {
                title: '🎓 Education',
                content: `
                    <div class="timeline">
                        <div class="timeline-item">
                            <span class="timeline-date">2025 - 2026</span>
                            <h6 class="mb-1">Bachelor in Embedded Computer Systems</h6>
                            <p class="text-muted small mb-2">University of Technology <i>Dakhla</i></p>
                            <p class="mb-0 small">Embedded programming, microcontrollers, IoT systems, system architecture.</p>
                        </div>
                        <div class="timeline-item">
                            <span class="timeline-date">2023 - 2025</span>
                            <h6 class="mb-1">Full Stack Web Development Diploma</h6>
                            <p class="text-muted small mb-2">ISTA</p>
                            <p class="mb-0 small">HTML, CSS, JavaScript, PHP, databases, full-stack application development.</p>
                        </div>
                        <div class="timeline-item">
                            <span class="timeline-date">2021 - 2023</span>
                            <h6 class="mb-1">BTS in Computer Systems Development</h6>
                            <p class="text-muted small mb-2">BTS</p>
                            <p class="mb-0 small">Programming fundamentals, software development, algorithmic thinking.</p>
                        </div>
                        <div class="timeline-item">
                            <span class="timeline-date">2020 - 2021</span>
                            <h6 class="mb-1">Baccalaureate in Physical Sciences</h6>
                            <p class="text-muted small mb-2">Lycée Mohammed 6</p>
                            <p class="mb-0 small">Mathematics, physics, analytical problem-solving skills.</p>
                        </div>
                    </div>
                `
            },
            projects: {
                title: '💼 Projects',
                content: `
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="project-card">
                                <div class="project-body">
                                    <h5 class="mb-2">Perfume Platform</h5>
                                    <p class="text-muted small mb-3">Full-stack shopping application with payment integration and admin dashboard.</p>
                                    <div class="project-tags">
                                        <span class="project-tag">Laravel</span>
                                        <span class="project-tag">JavaScript</span>
                                        <span class="project-tag">Bootstrap</span>
                                        <span class="project-tag">MySQL</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="project-card">
                                <div class="project-body">
                                    <h5 class="mb-2">School Management System</h5>
                                    <p class="text-muted small mb-3">A Complete platform for managing students, teachers, timetables, grades, and payments in real time.</p>
                                    <div class="project-tags">
                                        <span class="project-tag">Laravel</span>
                                        <span class="project-tag">MySQL</span>
                                        <span class="project-tag">Bootstrap</span>
                                        <span class="project-tag">Ajax</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="project-card">
                                <div class="project-body">
                                    <h5 class="mb-2">Portfolio Theme</h5>
                                    <p class="text-muted small mb-3">Clean, responsive HTML/CSS portfolio template for creative professionals.</p>
                                    <div class="project-tags">
                                        <span class="project-tag">HTML5</span>
                                        <span class="project-tag">Laravel</span>
                                        <span class="project-tag">Bootstrap</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `
            },
            contact: {
                title: '💌 Contact',
                content: `
                    <p class="text-center mb-4">Let's work together on your next project! ✨</p>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <h6 class="mb-1">Email</h6>
                        <p class="text-muted mb-0">Ritaelhajli9@gmail.com</p>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <h6 class="mb-1">Phone</h6>
                        <p class="text-muted mb-0">+212 783 983 334</p>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <h6 class="mb-1">Location</h6>
                        <p class="text-muted mb-0">Dakhla, Morocco</p>
                    </div>
                    <div class="social-links justify-content-center mt-4">
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    </div>
                `
            }
        };

        // DOM Elements
        const modalOverlay = document.getElementById('modalOverlay');
        const modalTitle = document.getElementById('modalTitle');
        const modalContent = document.getElementById('modalContent');
        const modalClose = document.getElementById('modalClose');
        const navLinks = document.querySelectorAll('.nav-link');
        const viewProjectsBtn = document.getElementById('viewProjectsBtn');

        // Open modal function
        function openModal(section) {
            const data = modalContents[section];
            if (data) {
                modalTitle.textContent = data.title;
                modalContent.innerHTML = data.content;
                modalOverlay.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent background scroll
                
                // Update active nav link
                navLinks.forEach(link => link.classList.remove('active'));
                document.querySelector(`[data-modal="${section}"]`)?.classList.add('active');
            }
        }

        // Close modal function
        function closeModal() {
            modalOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Event Listeners
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const section = link.getAttribute('data-modal');
                openModal(section);
            });
        });

        viewProjectsBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            openModal('projects');
        });

        modalClose.addEventListener('click', closeModal);
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) closeModal();
        });

        // Close with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
                closeModal();
            }
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.padding = '0.5rem 0';
                navbar.style.boxShadow = '0 4px 20px rgba(155, 137, 179, 0.2)';
            } else {
                navbar.style.padding = '1rem 0';
                navbar.style.boxShadow = '0 4px 20px rgba(155, 137, 179, 0.15)';
            }
        });

        // Smooth scroll for anchor links (fallback)
        document.querySelectorAll('a[href^="#"]:not([data-modal])').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });
    </script>
</body>
</html>