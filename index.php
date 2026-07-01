<?php
require_once 'config.php';

// Fetch the portfolio data
$data = get_portfolio_data();
$personal = $data['personal'];
$about = $data['about'];
$skills = $data['skills'];
$services = $data['services'];
$projects = $data['projects'];
$experience = $data['experience'];
$education = $data['education'];
$certifications = $data['certifications'];
$testimonials = $data['testimonials'];

// Get unique categories for projects to construct filter buttons dynamically
$project_categories = ['All'];
foreach ($projects as $project) {
    if (isset($project['category']) && !in_array($project['category'], $project_categories)) {
        $project_categories[] = $project['category'];
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($personal['name']); ?> | <?php echo htmlspecialchars($personal['title']); ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo htmlspecialchars($personal['bio_short']); ?>">
    <meta name="keywords" content="Sarthak Panbude, AI Web Developer, Engineering Student, Portfolio, Data Analyst, Web Developer, Java, Python, India">
    <meta name="author" content="<?php echo htmlspecialchars($personal['name']); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="http://<?php echo $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($personal['name']); ?> | <?php echo htmlspecialchars($personal['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($personal['bio_short']); ?>">
    <meta property="og:image" content="http://<?php echo $_SERVER['HTTP_HOST'] . '/' . htmlspecialchars($personal['profile_image']); ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="http://<?php echo $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="twitter:title" content="<?php echo htmlspecialchars($personal['name']); ?> | <?php echo htmlspecialchars($personal['title']); ?>">
    <meta property="twitter:description" content="<?php echo htmlspecialchars($personal['bio_short']); ?>">
    <meta property="twitter:image" content="http://<?php echo $_SERVER['HTTP_HOST'] . '/' . htmlspecialchars($personal['profile_image']); ?>">

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.15.1/devicon.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Person",
        "name": "<?php echo addslashes($personal['name']); ?>",
        "jobTitle": "<?php echo addslashes($personal['title']); ?>",
        "description": "<?php echo addslashes($personal['bio_short']); ?>",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "<?php echo addslashes($personal['location']); ?>"
        },
        "email": "<?php echo htmlspecialchars($personal['email']); ?>",
        "url": "http://<?php echo $_SERVER['HTTP_HOST']; ?>",
        "sameAs": [
            "<?php echo htmlspecialchars($personal['linkedin_url']); ?>",
            "<?php echo htmlspecialchars($personal['github_url']); ?>"
        ]
    }
    </script>
</head>
<body>

    <!-- Preloader -->
    <div id="preloader" role="status" aria-label="Loading portfolio">
        <div class="loader-content">
            <div class="loader-spinner"></div>
            <div class="loader-text">SARTHAK.DEV</div>
        </div>
    </div>

    <!-- Background Elements -->
    <div class="background-blur blur-1"></div>
    <div class="background-blur blur-2"></div>

    <!-- Navigation Header -->
    <header>
        <div class="scroll-progress" id="scroll-progress-bar"></div>
        <nav class="nav-container" aria-label="Main Navigation">
            <a href="#" class="logo" id="nav-logo">
                <i class="fas fa-brain"></i> SARTHAK.DEV
            </a>
            
            <ul class="nav-links" id="nav-links">
                <li><a href="#hero" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#experience">Experience</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            
            <div class="nav-actions">
                <button class="theme-toggle" id="theme-toggle-btn" aria-label="Toggle light and dark mode">
                    <i class="fas fa-sun"></i>
                </button>
                <a href="#contact" class="nav-cta">Let's Chat</a>
                <button class="menu-btn" id="menu-btn" aria-label="Open mobile menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </nav>
    </header>

    <!-- 1. Hero Section -->
    <section id="hero" class="hero">
        <div class="hero-bento bento-grid">
            <!-- Hero Main Details Card -->
            <div class="glass-card hero-main-card reveal">
                <div class="hero-greeting">WELCOME TO MY WORLD</div>
                <h1 class="hero-name">I'm <?php echo htmlspecialchars($personal['name']); ?></h1>
                <div class="hero-headline">
                    <span>Specialized in </span>
                    <span class="typed-text" data-roles='<?php echo json_encode($personal['headline_roles']); ?>'>AI Web Dev</span>
                </div>
                <p class="hero-bio"><?php echo htmlspecialchars($personal['bio_short']); ?></p>
                
                <div class="hero-actions">
                    <a href="<?php echo htmlspecialchars($personal['resume_url']); ?>" class="btn btn-primary" download>
                        <i class="fas fa-download"></i> Download Resume
                    </a>
                    <a href="#contact" class="btn btn-secondary">
                        <i class="fas fa-paper-plane"></i> Contact Me
                    </a>
                </div>
                
                <div class="social-links">
                    <a href="<?php echo htmlspecialchars($personal['linkedin_url']); ?>" class="social-icon" target="_blank" aria-label="LinkedIn Profile">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($personal['github_url']); ?>" class="social-icon" target="_blank" aria-label="GitHub Profile">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="mailto:<?php echo htmlspecialchars($personal['email']); ?>" class="social-icon" aria-label="Send Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>

            <!-- Hero Profile Card -->
            <div class="glass-card hero-profile-card reveal">
                <div class="profile-img-container">
                    <img src="<?php echo htmlspecialchars($personal['profile_image']); ?>" alt="<?php echo htmlspecialchars($personal['name']); ?>" onerror="this.src='https://placehold.co/400x400/121226/ffffff?text=SP';">
                </div>
                <span class="badge"><i class="fas fa-circle-check"></i> Available for Internships</span>
                <h3><?php echo htmlspecialchars($personal['name']); ?></h3>
                <p style="color: var(--text-secondary); font-size: 0.9rem; margin-top: 0.2rem;">
                    <i class="fas fa-map-marker-alt" style="color: var(--accent-secondary); margin-right: 5px;"></i>
                    <?php echo htmlspecialchars($personal['location']); ?>
                </p>
            </div>

            <!-- Hero Numeric Metrics Bento Rows -->
            <?php foreach ($about['core_stats'] as $stat): ?>
                <div class="glass-card hero-stat-card bento-col-3 reveal">
                    <div class="hero-stat-val"><?php echo htmlspecialchars($stat['value']); ?></div>
                    <div class="hero-stat-lbl"><?php echo htmlspecialchars($stat['label']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 2. About Section -->
    <section id="about" class="reveal">
        <div class="section-header">
            <span class="section-tag">Overview</span>
            <h2 class="section-title">About <span>Me</span></h2>
        </div>
        
        <div class="about-bento bento-grid">
            <div class="glass-card about-main-card">
                <h3 class="hero-greeting" style="margin-bottom: 1rem;">MY BACKGROUND</h3>
                <p class="about-text"><?php echo htmlspecialchars($personal['bio_long']); ?></p>
                <p class="about-text"><?php echo htmlspecialchars($about['career_summary']); ?></p>
                
                <h4 style="margin-top: 2rem; font-family: var(--font-heading);">Core Interests</h4>
                <div class="interests-grid">
                    <?php foreach ($about['interests'] as $interest): ?>
                        <span class="interest-tag">
                            <i class="fas fa-star"></i> <?php echo htmlspecialchars($interest); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="glass-card about-details-card">
                <h3 class="hero-greeting" style="margin-bottom: 1.5rem;">QUICK INFO</h3>
                <ul class="info-list">
                    <li>
                        <span class="info-lbl">Full Name</span>
                        <span class="info-val"><?php echo htmlspecialchars($personal['name']); ?></span>
                    </li>
                    <li>
                        <span class="info-lbl">Focus</span>
                        <span class="info-val"><?php echo htmlspecialchars($personal['title']); ?></span>
                    </li>
                    <li>
                        <span class="info-lbl">Location</span>
                        <span class="info-val"><?php echo htmlspecialchars($personal['location']); ?></span>
                    </li>
                    <li>
                        <span class="info-lbl">Email</span>
                        <span class="info-val"><?php echo htmlspecialchars($personal['email']); ?></span>
                    </li>
                    <li>
                        <span class="info-lbl">WhatsApp</span>
                        <span class="info-val"><?php echo htmlspecialchars($personal['whatsapp_number']); ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- 3. Skills Section -->
    <section id="skills" class="reveal">
        <div class="section-header">
            <span class="section-tag">Competencies</span>
            <h2 class="section-title">Tech <span>Skills</span></h2>
        </div>
        
        <div class="skills-controls">
            <div class="search-wrapper">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="skill-search" class="search-input" placeholder="Search skill (e.g. Java, Python)..." aria-label="Search skills">
            </div>
        </div>
        
        <div class="skills-bento">
            <?php foreach ($skills as $catIndex => $categoryData): ?>
                <div class="glass-card skills-category-card reveal" data-category="<?php echo htmlspecialchars($categoryData['category']); ?>">
                    <h3 style="font-family: var(--font-heading); font-size: 1.3rem; margin-bottom: 1.2rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-laptop-code" style="color: var(--accent-primary);"></i>
                        <?php echo htmlspecialchars($categoryData['category']); ?>
                    </h3>
                    
                    <div class="skills-list">
                        <?php foreach ($categoryData['items'] as $skill): ?>
                            <div class="skill-item">
                                <div class="skill-info">
                                    <span class="skill-name">
                                        <?php if (strpos($skill['icon_class'], 'devicon') !== false): ?>
                                            <i class="<?php echo htmlspecialchars($skill['icon_class']); ?>"></i>
                                        <?php else: ?>
                                            <i class="<?php echo htmlspecialchars($skill['icon_class']); ?>" style="color: var(--accent-secondary);"></i>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($skill['name']); ?>
                                    </span>
                                    <span class="skill-percentage"><?php echo htmlspecialchars($skill['level']); ?>%</span>
                                </div>
                                <div class="skill-bar-bg">
                                    <div class="skill-bar-fill" data-level="<?php echo htmlspecialchars($skill['level']); ?>"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 4. Services Section -->
    <section id="services" class="reveal">
        <div class="section-header">
            <span class="section-tag">Offerings</span>
            <h2 class="section-title">What I <span>Do</span></h2>
        </div>
        
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
                <div class="glass-card service-card reveal">
                    <div class="service-icon">
                        <i class="<?php echo htmlspecialchars($service['icon']); ?>"></i>
                    </div>
                    <h3 class="service-title"><?php echo htmlspecialchars($service['title']); ?></h3>
                    <p class="service-desc"><?php echo htmlspecialchars($service['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 5. Projects Section -->
    <section id="projects" class="reveal">
        <div class="section-header">
            <span class="section-tag">Showcase</span>
            <h2 class="section-title">Latest <span>Projects</span></h2>
        </div>
        
        <div class="projects-controls">
            <div class="projects-bar">
                <div class="filter-buttons">
                    <?php foreach ($project_categories as $index => $cat): ?>
                        <button class="filter-btn <?php echo $index === 0 ? 'active' : ''; ?>" data-target="<?php echo htmlspecialchars($cat); ?>">
                            <?php echo htmlspecialchars($cat); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                
                <select id="project-sort" class="sort-select" aria-label="Sort projects">
                    <option value="date-latest">Date: Newest First</option>
                    <option value="date-oldest">Date: Oldest First</option>
                    <option value="name-asc">Alphabetical: A-Z</option>
                    <option value="name-desc">Alphabetical: Z-A</option>
                </select>
            </div>
            
            <div class="search-wrapper" style="max-width: 100%;">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="project-search" class="search-input" placeholder="Search projects by title, description or tag..." aria-label="Search projects">
            </div>
        </div>
        
        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
                <div class="glass-card project-card reveal" 
                     data-title="<?php echo htmlspecialchars($project['title']); ?>" 
                     data-description="<?php echo htmlspecialchars($project['description']); ?>" 
                     data-category="<?php echo htmlspecialchars($project['category']); ?>" 
                     data-date="<?php echo htmlspecialchars($project['date_created']); ?>" 
                     data-technologies="<?php echo htmlspecialchars(implode(', ', $project['technologies'])); ?>">
                    
                    <div class="project-img-wrapper">
                        <img src="<?php echo htmlspecialchars($project['image_url']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" onerror="this.src='https://placehold.co/600x400/121226/ffffff?text=Project+Mockup';">
                        <div class="project-overlay">
                            <?php if (!empty($project['demo_url']) && $project['demo_url'] !== '#'): ?>
                                <a href="<?php echo htmlspecialchars($project['demo_url']); ?>" class="project-btn" target="_blank" aria-label="Live Demo link">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($project['github_url']) && $project['github_url'] !== '#'): ?>
                                <a href="<?php echo htmlspecialchars($project['github_url']); ?>" class="project-btn" target="_blank" aria-label="GitHub Repository link">
                                    <i class="fab fa-github"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="project-content">
                        <span class="project-cat"><?php echo htmlspecialchars($project['category']); ?></span>
                        <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p class="project-desc"><?php echo htmlspecialchars($project['description']); ?></p>
                        
                        <div class="project-tags">
                            <?php foreach ($project['technologies'] as $tech): ?>
                                <span class="project-tag"><?php echo htmlspecialchars($tech); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 6. Experience Timeline Section -->
    <section id="experience" class="reveal">
        <div class="section-header">
            <span class="section-tag">Career Path</span>
            <h2 class="section-title">My <span>Experience</span></h2>
        </div>
        
        <div class="timeline">
            <?php foreach ($experience as $exp): ?>
                <div class="timeline-item reveal">
                    <div class="timeline-dot"></div>
                    <div class="glass-card timeline-content">
                        <div class="timeline-date"><?php echo htmlspecialchars($exp['duration']); ?></div>
                        <h3 class="timeline-title"><?php echo htmlspecialchars($exp['job_title']); ?></h3>
                        <span class="timeline-company"><?php echo htmlspecialchars($exp['company']); ?></span>
                        
                        <ul class="timeline-desc">
                            <?php foreach ($exp['description'] as $point): ?>
                                <li><?php echo htmlspecialchars($point); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 7. Education & Certifications Section -->
    <section id="edu-cert" class="reveal">
        <div class="edu-cert-layout">
            <!-- Education Column -->
            <div class="edu-column reveal">
                <h3 class="edu-column-title">
                    <i class="fas fa-graduation-cap"></i> Academic Studies
                </h3>
                
                <div class="edu-list">
                    <?php foreach ($education as $edu): ?>
                        <div class="glass-card edu-item">
                            <h4 class="edu-degree"><?php echo htmlspecialchars($edu['degree']); ?></h4>
                            <div class="edu-inst"><?php echo htmlspecialchars($edu['institution']); ?></div>
                            <div class="edu-meta">
                                <span><i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($edu['duration']); ?></span>
                                <span class="edu-grade"><?php echo htmlspecialchars($edu['grade']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Certifications Column -->
            <div class="cert-column reveal">
                <h3 class="cert-column-title">
                    <i class="fas fa-certificate"></i> Certifications
                </h3>
                
                <div class="cert-list">
                    <?php foreach ($certifications as $cert): ?>
                        <div class="glass-card cert-item">
                            <h4 class="cert-name"><?php echo htmlspecialchars($cert['name']); ?></h4>
                            <div class="cert-issuer">Issued by <?php echo htmlspecialchars($cert['issuer']); ?></div>
                            <div class="cert-meta">
                                <span><i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($cert['date']); ?></span>
                                <?php if (!empty($cert['credential_url']) && $cert['credential_url'] !== '#'): ?>
                                    <a href="<?php echo htmlspecialchars($cert['credential_url']); ?>" class="cert-link" target="_blank">
                                        Verify <i class="fas fa-arrow-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Testimonials Section -->
    <section id="testimonials" class="reveal">
        <div class="section-header">
            <span class="section-tag">Endorsements</span>
            <h2 class="section-title">Client <span>Vibe</span></h2>
        </div>
        
        <div class="testimonials-carousel-container glass-card reveal">
            <div class="testimonials-track">
                <?php foreach ($testimonials as $t): ?>
                    <div class="testimonial-slide">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p class="testimonial-text">"<?php echo htmlspecialchars($t['text']); ?>"</p>
                        
                        <div class="testimonial-author">
                            <?php if (!empty($t['avatar_url'])): ?>
                                <img src="<?php echo htmlspecialchars($t['avatar_url']); ?>" class="testimonial-avatar" alt="<?php echo htmlspecialchars($t['client_name']); ?>">
                            <?php else: ?>
                                <div class="testimonial-avatar" style="display:flex; justify-content:center; align-items:center; background: var(--bg-tertiary); color: var(--accent-primary); font-weight:700;">
                                    <?php echo substr($t['client_name'], 0, 1); ?>
                                </div>
                            <?php endif; ?>
                            <div class="author-name"><?php echo htmlspecialchars($t['client_name']); ?></div>
                            <div class="author-role"><?php echo htmlspecialchars($t['position']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="carousel-indicators"></div>
        </div>
    </section>

    <!-- 9. Contact Section -->
    <section id="contact" class="reveal" style="margin-bottom: 4rem;">
        <div class="section-header">
            <span class="section-tag">Get in Touch</span>
            <h2 class="section-title">Start a <span>Project</span></h2>
        </div>
        
        <div class="contact-layout">
            <div class="contact-info-column reveal">
                <h3 style="font-family: var(--font-heading); font-size: 1.5rem; margin-bottom: 1rem;">Let's discuss something great!</h3>
                <p style="color: var(--text-secondary); margin-bottom: 2rem;">Feel free to drop a line, ping me on WhatsApp, or send a detailed proposal here.</p>
                
                <div class="glass-card contact-card-item">
                    <div class="contact-card-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-card-content">
                        <h4>Email</h4>
                        <p><?php echo htmlspecialchars($personal['email']); ?></p>
                    </div>
                </div>
                
                <div class="glass-card contact-card-item">
                    <div class="contact-card-icon"><i class="fab fa-whatsapp"></i></div>
                    <div class="contact-card-content">
                        <h4>WhatsApp</h4>
                        <p><?php echo htmlspecialchars($personal['whatsapp_number']); ?></p>
                    </div>
                </div>
                
                <div class="contact-cta-buttons">
                    <?php 
                        $wa_num = preg_replace('/[^0-9]/', '', $personal['whatsapp_number']); 
                        if (strlen($wa_num) === 10) {
                            $wa_num = '91' . $wa_num;
                        }
                    ?>
                    <a href="https://wa.me/<?php echo $wa_num; ?>?text=Hi%20Sarthak,%20I%20saw%20your%20portfolio..." class="btn btn-whatsapp" target="_blank">
                        <i class="fab fa-whatsapp"></i> Direct Chat on WhatsApp
                    </a>
                </div>
            </div>
            
            <div class="glass-card contact-form-card reveal">
                <div id="form-status-message" class="form-status"></div>
                <form id="portfolio-contact-form" data-email="<?php echo htmlspecialchars($personal['email']); ?>">
                    <div class="admin-grid-2">
                        <div class="form-group">
                            <label for="contact-name">Your Name</label>
                            <input type="text" id="contact-name" class="form-control" placeholder="Jane Doe" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Your Email</label>
                            <input type="email" id="contact-email" class="form-control" placeholder="jane@example.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contact-subject">Subject</label>
                        <input type="text" id="contact-subject" class="form-control" placeholder="Project Inquiry / Job Opportunity" required>
                    </div>
                    <div class="form-group">
                        <label for="contact-message">Message</label>
                        <textarea id="contact-message" class="form-control" placeholder="Tell me about your project detail..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- 10. Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-logo">
                <a href="#" class="logo" style="font-size: 1.8rem;">
                    <i class="fas fa-brain"></i> SARTHAK.DEV
                </a>
                <p class="footer-tagline"><?php echo htmlspecialchars($personal['title']); ?></p>
            </div>
            
            <div class="footer-nav">
                <a href="#hero">Home</a>
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#services">Services</a>
                <a href="#projects">Projects</a>
                <a href="#experience">Experience</a>
                <a href="#contact">Contact</a>
            </div>
            
            <div class="footer-bottom">
                <div>&copy; <?php echo date('Y'); ?> Sarthak Panbude. All rights reserved.</div>
                <div class="footer-bottom-links">
                    <a href="<?php echo htmlspecialchars($personal['linkedin_url']); ?>" target="_blank" aria-label="LinkedIn Profile"><i class="fab fa-linkedin"></i></a>
                    <a href="<?php echo htmlspecialchars($personal['github_url']); ?>" target="_blank" aria-label="GitHub Profile"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="back-to-top" aria-label="Scroll back to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Master Scripts -->
    <script src="assets/js/main.js"></script>
</body>
</html>
