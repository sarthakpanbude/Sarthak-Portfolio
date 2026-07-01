/**
 * Sarthak Portfolio - Main JavaScript
 * Interactive elements, filters, theme control, and animations.
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Preloader Fadeout
    const preloader = document.getElementById('preloader');
    if (preloader) {
        window.addEventListener('load', () => {
            setTimeout(() => {
                preloader.style.opacity = '0';
                preloader.style.visibility = 'hidden';
            }, 300);
        });
        // Fallback if load event already fired
        if (document.readyState === 'complete') {
            setTimeout(() => {
                preloader.style.opacity = '0';
                preloader.style.visibility = 'hidden';
            }, 300);
        }
    }

    // 2. Theme Control (Light / Dark Mode)
    const themeToggleBtn = document.getElementById('theme-toggle-btn');
    const themeIcon = themeToggleBtn ? themeToggleBtn.querySelector('i') : null;
    
    // Check saved theme or system preference
    const savedTheme = localStorage.getItem('theme');
    const systemPrefersLight = window.matchMedia('(prefers-color-scheme: light)').matches;
    
    const setLocaleTheme = (theme) => {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        
        if (themeIcon) {
            if (theme === 'light') {
                themeIcon.className = 'fas fa-moon';
            } else {
                themeIcon.className = 'fas fa-sun';
            }
        }
    };
    
    if (savedTheme) {
        setLocaleTheme(savedTheme);
    } else if (systemPrefersLight) {
        setLocaleTheme('light');
    } else {
        setLocaleTheme('dark'); // Default
    }
    
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            setLocaleTheme(newTheme);
        });
    }

    // 3. Mobile Navigation Menu Toggle
    const menuBtn = document.getElementById('menu-btn');
    const navLinks = document.getElementById('nav-links');
    
    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            const icon = menuBtn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            }
        });

        // Close menu when clicking a link
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                const icon = menuBtn.querySelector('i');
                if (icon) {
                    icon.className = 'fas fa-bars';
                }
            });
        });
    }

    // 4. Typing Effect for Hero Title
    const typingSpan = document.querySelector('.typed-text');
    if (typingSpan && typingSpan.dataset.roles) {
        const roles = JSON.parse(typingSpan.dataset.roles);
        let roleIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typeSpeed = 100;
        
        const typeEffect = () => {
            const currentRole = roles[roleIndex];
            
            if (isDeleting) {
                typingSpan.textContent = currentRole.substring(0, charIndex - 1);
                charIndex--;
                typeSpeed = 50;
            } else {
                typingSpan.textContent = currentRole.substring(0, charIndex + 1);
                charIndex++;
                typeSpeed = 150;
            }
            
            if (!isDeleting && charIndex === currentRole.length) {
                typeSpeed = 2000; // Pause at full word
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
                typeSpeed = 500; // Pause before typing next word
            }
            
            setTimeout(typeEffect, typeSpeed);
        };
        
        setTimeout(typeEffect, 1000);
    }

    // 5. Scroll Progress Bar & Back to Top & Active Nav Indicator
    const progressBar = document.getElementById('scroll-progress-bar');
    const backToTopBtn = document.getElementById('back-to-top');
    const header = document.querySelector('header');
    const sections = document.querySelectorAll('section[id]');
    const navAnchors = document.querySelectorAll('.nav-links a');

    window.addEventListener('scroll', () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const scrollPercent = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
        
        // Scroll Progress Bar
        if (progressBar) {
            progressBar.style.width = scrollPercent + '%';
        }
        
        // Header Scrolled Glass State
        if (header) {
            if (scrollTop > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
        
        // Back To Top Button
        if (backToTopBtn) {
            if (scrollTop > 400) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        }
        
        // Active Nav Link highlight on Scroll
        let currentSecId = '';
        sections.forEach(sec => {
            const sectionTop = sec.offsetTop - 120;
            const sectionHeight = sec.offsetHeight;
            if (scrollTop >= sectionTop && scrollTop < sectionTop + sectionHeight) {
                currentSecId = sec.getAttribute('id');
            }
        });
        
        if (currentSecId) {
            navAnchors.forEach(a => {
                a.classList.remove('active');
                if (a.getAttribute('href') === '#' + currentSecId) {
                    a.classList.add('active');
                }
            });
        }
    });

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // 6. Viewport Scroll Reveal Animations
    const revealElements = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
        const triggerBottom = window.innerHeight * 0.85;
        revealElements.forEach(el => {
            const elTop = el.getBoundingClientRect().top;
            if (elTop < triggerBottom) {
                el.classList.add('active');
                
                // If it contains skill bar fills, animate them
                const barFills = el.querySelectorAll('.skill-bar-fill');
                barFills.forEach(bar => {
                    const level = bar.dataset.level;
                    bar.style.width = level + '%';
                });
            }
        });
    };
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Trigger initially for top items

    // 7. Testimonials Carousel
    const track = document.querySelector('.testimonials-track');
    const slides = Array.from(document.querySelectorAll('.testimonial-slide'));
    const indicatorsContainer = document.querySelector('.carousel-indicators');
    
    if (track && slides.length > 0) {
        let slideWidth = slides[0].getBoundingClientRect().width;
        let currentIndex = 0;
        let timer;
        
        // Dynamically compute slide width on resize
        window.addEventListener('resize', () => {
            slideWidth = slides[0].getBoundingClientRect().width;
            moveToSlide(currentIndex);
        });
        
        // Create indicator dots
        slides.forEach((_, idx) => {
            const dot = document.createElement('button');
            dot.className = `indicator ${idx === 0 ? 'active' : ''}`;
            dot.setAttribute('aria-label', `Testimonial Slide ${idx + 1}`);
            indicatorsContainer.appendChild(dot);
            
            dot.addEventListener('click', () => {
                clearInterval(timer);
                moveToSlide(idx);
                startAutoPlay();
            });
        });
        
        const indicators = Array.from(indicatorsContainer.querySelectorAll('.indicator'));
        
        const moveToSlide = (index) => {
            track.style.transform = `translateX(-${slideWidth * index}px)`;
            indicators.forEach(dot => dot.classList.remove('active'));
            indicators[index].classList.add('active');
            currentIndex = index;
        };
        
        const nextSlide = () => {
            let nextIndex = currentIndex + 1;
            if (nextIndex >= slides.length) {
                nextIndex = 0;
            }
            moveToSlide(nextIndex);
        };
        
        const startAutoPlay = () => {
            timer = setInterval(nextSlide, 5000);
        };
        
        startAutoPlay();
    }

    // 8. Dynamic Frontend Project Filter and Search System
    const projectSearchInput = document.getElementById('project-search');
    const projectSortSelect = document.getElementById('project-sort');
    const projectFilterBtns = document.querySelectorAll('.filter-buttons .filter-btn[data-target]');
    const projectGrid = document.querySelector('.projects-grid');
    const projectCards = Array.from(document.querySelectorAll('.project-card'));
    
    const filterAndSearchProjects = () => {
        if (!projectGrid) return;
        
        const searchQuery = projectSearchInput ? projectSearchInput.value.toLowerCase().trim() : '';
        
        // Get selected filter category
        let activeCategory = 'all';
        const activeFilterBtn = document.querySelector('.filter-buttons .filter-btn.active[data-target]');
        if (activeFilterBtn) {
            activeCategory = activeFilterBtn.dataset.target.toLowerCase();
        }
        
        // Filter card visibility
        projectCards.forEach(card => {
            const title = card.dataset.title.toLowerCase();
            const desc = card.dataset.description.toLowerCase();
            const category = card.dataset.category.toLowerCase();
            const technologies = card.dataset.technologies.toLowerCase();
            
            const matchesSearch = title.includes(searchQuery) || desc.includes(searchQuery) || technologies.includes(searchQuery);
            const matchesCategory = activeCategory === 'all' || category === activeCategory;
            
            if (matchesSearch && matchesCategory) {
                card.style.display = 'flex';
                card.classList.add('reveal-active');
            } else {
                card.style.display = 'none';
                card.classList.remove('reveal-active');
            }
        });
        
        // Sort visible projects
        sortProjects();
    };

    const sortProjects = () => {
        if (!projectGrid || !projectSortSelect) return;
        
        const sortBy = projectSortSelect.value;
        const visibleCards = projectCards.filter(card => card.style.display !== 'none');
        
        visibleCards.sort((a, b) => {
            if (sortBy === 'name-asc') {
                return a.dataset.title.localeCompare(b.dataset.title);
            } else if (sortBy === 'name-desc') {
                return b.dataset.title.localeCompare(a.dataset.title);
            } else if (sortBy === 'date-oldest') {
                return new Date(a.dataset.date) - new Date(b.dataset.date);
            } else { // 'date-latest' (Default)
                return new Date(b.dataset.date) - new Date(a.dataset.date);
            }
        });
        
        // Re-append cards in sorted order to the grid
        visibleCards.forEach(card => {
            projectGrid.appendChild(card);
        });
    };

    if (projectSearchInput) {
        projectSearchInput.addEventListener('input', filterAndSearchProjects);
    }
    
    if (projectSortSelect) {
        projectSortSelect.addEventListener('change', sortProjects);
    }
    
    projectFilterBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            projectFilterBtns.forEach(b => b.classList.remove('active'));
            e.currentTarget.classList.add('active');
            filterAndSearchProjects();
        });
    });

    // Make project cards clickable to redirect to their GitHub repository
    const projectGridContainer = document.querySelector('.projects-grid');
    if (projectGridContainer) {
        projectGridContainer.addEventListener('click', (e) => {
            const card = e.target.closest('.project-card');
            if (!card) return;
            
            // If the user clicked on a specific action button inside the overlay, let it handle naturally
            if (e.target.closest('.project-btn')) {
                return;
            }
            
            const githubUrl = card.querySelector('a[aria-label="GitHub Repository link"]')?.href;
            if (githubUrl && githubUrl !== '#') {
                window.open(githubUrl, '_blank');
            }
        });
    }

    // 9. Skills Real-time Filter & Search
    const skillSearchInput = document.getElementById('skill-search');
    const skillCategories = document.querySelectorAll('.skills-category-card');
    
    if (skillSearchInput) {
        skillSearchInput.addEventListener('input', () => {
            const query = skillSearchInput.value.toLowerCase().trim();
            
            skillCategories.forEach(cat => {
                let visibleSkillsCount = 0;
                const skillItems = cat.querySelectorAll('.skill-item');
                
                skillItems.forEach(item => {
                    const skillName = item.querySelector('.skill-name').textContent.toLowerCase();
                    if (skillName.includes(query)) {
                        item.style.display = 'block';
                        visibleSkillsCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                // Hide whole category container if no skills match in it
                if (visibleSkillsCount > 0 || query === '') {
                    cat.style.display = 'block';
                } else {
                    cat.style.display = 'none';
                }
            });
        });
    }

    // 10. Interactive Contact Form Handler (Direct Redirection / Fallback)
    const contactForm = document.getElementById('portfolio-contact-form');
    const formStatus = document.getElementById('form-status-message');
    
    if (contactForm && formStatus) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const name = document.getElementById('contact-name').value.trim();
            const email = document.getElementById('contact-email').value.trim();
            const subject = document.getElementById('contact-subject').value.trim();
            const message = document.getElementById('contact-message').value.trim();
            
            if (!name || !email || !subject || !message) {
                formStatus.className = 'form-status error';
                formStatus.textContent = 'Please fill out all required fields.';
                return;
            }
            
            // Show sending spinner / status
            formStatus.className = 'form-status';
            formStatus.style.display = 'block';
            formStatus.textContent = 'Preparing your message...';
            
            // Standard action - open WhatsApp link or mail client based on options
            // We compose a neat message template
            const emailBody = `Name: ${name}%0D%0AEmail: ${email}%0D%0ASubject: ${subject}%0D%0A%0D%0AMessage:%0D%0A${message}`;
            
            // Set timeout to success and redirect
            setTimeout(() => {
                formStatus.className = 'form-status success';
                formStatus.textContent = 'Redirecting to email client... Thank you!';
                
                // Redirect via mailto
                window.location.href = `mailto:${contactForm.dataset.email}?subject=${encodeURIComponent(subject)}&body=${emailBody}`;
                
                contactForm.reset();
            }, 1000);
        });
    }
});
