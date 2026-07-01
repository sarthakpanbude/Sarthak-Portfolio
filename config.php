<?php
/**
 * Configuration and global utilities for Sarthak Portfolio
 * Easily customizable settings
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Configuration
define('ADMIN_USER', 'admin');
// Default password is 'admin123'. You can change this hash by running password_hash() in PHP.
define('ADMIN_PASS_HASH', '$2y$10$5HttXf8sgTAJPLlPp9GV6eJepXIXHJ3YnlUIZuYBIkERkGTVSDasW');

// Path Configuration
define('BASE_DIR', __DIR__);
define('DATA_FILE', BASE_DIR . '/data.json');
define('UPLOAD_DIR', BASE_DIR . '/assets/uploads');
define('PROJECT_UPLOAD_DIR', UPLOAD_DIR . '/projects');

// Ensure upload folders exist
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
if (!is_dir(PROJECT_UPLOAD_DIR)) {
    mkdir(PROJECT_UPLOAD_DIR, 0755, true);
}

/**
 * Fetch portfolio data from JSON database
 * Returns associative array
 */
function get_portfolio_data() {
    if (!file_exists(DATA_FILE)) {
        // Create an empty json file or seed default database
        save_portfolio_data(get_default_data());
        return get_default_data();
    }
    
    $json_content = file_get_contents(DATA_FILE);
    $data = json_decode($json_content, true);
    
    if ($data === null) {
        return get_default_data();
    }
    
    return $data;
}

/**
 * Save portfolio data back to JSON database
 */
function save_portfolio_data($data) {
    $json_content = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return file_put_contents(DATA_FILE, $json_content) !== false;
}

/**
 * Default Seed Data (used when data.json is missing or corrupted)
 */
function get_default_data() {
    return [
        "personal" => [
            "name" => "Sarthak Panbude",
            "title" => "Computer Science Engineering Student & AI Developer",
            "headline_roles" => ["Computer Science Engineering Student", "AI Developer & Automation Intern", "Data Analyst"],
            "bio_short" => "Computer Science Engineering Student and AI Developer & Automation Intern specialized in building intelligent systems, automated workflows, and data visualization dashboards.",
            "bio_long" => "I am a Computer Science Engineering student with a deep focus on Artificial Intelligence and Automation. From training and optimizing machine learning models to creating interactive data dashboards and building clean, responsive interfaces, I aim to deploy intelligent solutions that simplify complex workflows. My background includes hands-on experience as an AI & Automation Intern and a Data Analyst.",
            "profile_image" => "assets/uploads/profile.jpg",
            "resume_url" => "assets/uploads/resume.pdf",
            "whatsapp_number" => "8830106518",
            "email" => "panbudesarthak2006@gmail.com",
            "location" => "Nashik, Maharashtra",
            "linkedin_url" => "https://www.linkedin.com/in/sarthak-panbude-607191330",
            "github_url" => "https://github.com/sarthakpanbude"
        ],
        "about" => [
            "career_summary" => "Pursuing a Bachelor of Engineering with hands-on experience in Java web technologies, Python data analytics, and modern JavaScript framework interfaces. Co-authored academic research in campus management solutions.",
            "goals" => "Seeking to leverage software engineering and machine learning principles to deploy production-ready applications that simplify real-world workloads.",
            "interests" => ["Artificial Intelligence", "Full Stack Development", "Data Analytics", "UI/UX Design", "Academic Research"],
            "core_stats" => [
                ["label" => "Projects Completed", "value" => "12+"],
                ["label" => "Certifications", "value" => "8+"],
                ["label" => "Research Papers", "value" => "1"],
                ["label" => "Internship Months", "value" => "3+"]
            ]
        ],
        "skills" => [
            [
                "category" => "Programming Languages",
                "items" => [
                    ["name" => "Java", "level" => 90, "icon_class" => "devicon-java-plain colored"],
                    ["name" => "Python", "level" => 85, "icon_class" => "devicon-python-plain colored"],
                    ["name" => "JavaScript", "level" => 88, "icon_class" => "devicon-javascript-plain colored"],
                    ["name" => "PHP", "level" => 80, "icon_class" => "devicon-php-plain colored"],
                    ["name" => "C++", "level" => 70, "icon_class" => "devicon-cplusplus-plain colored"]
                ]
            ],
            [
                "category" => "Frontend",
                "items" => [
                    ["name" => "HTML5", "level" => 95, "icon_class" => "devicon-html5-plain colored"],
                    ["name" => "CSS3", "level" => 90, "icon_class" => "devicon-css3-plain colored"],
                    ["name" => "Tailwind CSS", "level" => 85, "icon_class" => "devicon-tailwindcss-plain colored"],
                    ["name" => "ReactJS", "level" => 80, "icon_class" => "devicon-react-original colored"]
                ]
            ],
            [
                "category" => "Backend & Databases",
                "items" => [
                    ["name" => "Node.js", "level" => 75, "icon_class" => "devicon-nodejs-plain colored"],
                    ["name" => "Express", "level" => 75, "icon_class" => "devicon-express-original"],
                    ["name" => "MySQL", "level" => 85, "icon_class" => "devicon-mysql-plain colored"],
                    ["name" => "MongoDB", "level" => 78, "icon_class" => "devicon-mongodb-plain colored"]
                ]
            ],
            [
                "category" => "AI & Data Tools",
                "items" => [
                    ["name" => "OpenAI API", "level" => 82, "icon_class" => "fas fa-robot"],
                    ["name" => "Pandas & NumPy", "level" => 80, "icon_class" => "devicon-pandas-plain colored"],
                    ["name" => "TensorFlow", "level" => 65, "icon_class" => "devicon-tensorflow-line colored"],
                    ["name" => "Jupyter Notebook", "level" => 85, "icon_class" => "devicon-jupyter-plain colored"]
                ]
            ]
        ],
        "services" => [
            [
                "title" => "AI-Powered Business Solutions",
                "description" => "Developing intelligent solutions that combine AI with web applications, chatbots, automation systems, and productivity tools for businesses.\n\nProjects:\n• AI Chatbots\n• Automation Dashboards\n• CRM Automation\n• Document Automation\n• Portfolio Websites\n• Custom AI Tools",
                "icon" => "fas fa-rocket"
            ],
            [
                "title" => "AI Development",
                "description" => "Building AI applications using LLMs, APIs, prompt engineering, and autonomous agents.",
                "icon" => "fas fa-robot"
            ],
            [
                "title" => "Project Documentation",
                "description" => "Creating professional project reports, synopsis, presentations, research papers, and technical documentation for engineering and diploma students.",
                "icon" => "fas fa-file-alt"
            ]
        ],
        "projects" => [
            [
                "id" => "proj-1",
                "title" => "E-Commerce Sales Dashboard",
                "description" => "Created an interactive E-Commerce Sales Dashboard using Power BI to analyze key sales performance metrics. Designed visual reports to track revenue trends, regional sales distribution, and top-selling product categories, enabling data-driven decision-making.",
                "technologies" => ["SQL", "Power BI", "Microsoft Excel", "Data Analysis"],
                "image_url" => "assets/uploads/projects/ecommerce_dashboard.png",
                "demo_url" => "#",
                "github_url" => "https://github.com/sarthakpanbude/E-Commerce-Sales-Multi-Table-SQL-Power-BI-.git",
                "category" => "Data Analysis",
                "date_created" => "2025-12-01"
            ],
            [
                "id" => "proj-2",
                "title" => "Election Result Power BI Dashboard",
                "description" => "Developed a Power BI dashboard to analyze and visualize election data, highlighting voting patterns, party performance, and demographic insights for a clear, data-driven overview.",
                "technologies" => ["Power BI", "SQL", "Data Visualization"],
                "image_url" => "assets/uploads/projects/election_dashboard.png",
                "demo_url" => "#",
                "github_url" => "https://github.com/sarthakpanbude/Election-Result-Power-Bi-Dashboard.git",
                "category" => "Data Analysis",
                "date_created" => "2025-11-01"
            ],
            [
                "id" => "proj-3",
                "title" => "Zepto Sales & Performance Power BI Dashboard",
                "description" => "Created a Power BI dashboard to analyze Zepto's sales trends, delivery performance, and customer metrics, providing actionable insights for business optimization.",
                "technologies" => ["Power BI", "SQL", "Data Visualization", "Business Intelligence"],
                "image_url" => "assets/uploads/projects/zepto_dashboard.png",
                "demo_url" => "#",
                "github_url" => "https://github.com/sarthakpanbude/Zepto-Sales-Performance-Power-BI-Dashboard.git",
                "category" => "Data Analysis",
                "date_created" => "2025-11-15"
            ]
        ],
        "experience" => [
            [
                "job_title" => "Data Analyst Intern",
                "company" => "TechnoHacks EduTech",
                "duration" => "Jun 2025 - Sep 2025",
                "description" => [
                    "Performed exploratory data analysis (EDA) on client sales records to pinpoint bottlenecks.",
                    "Built regression models predicting user trends to streamline regional product distribution.",
                    "Collaborated with developers to integrate visual charts in administrative dashboards."
                ],
                "current" => false
            ],
            [
                "job_title" => "Freelance AI Developer",
                "company" => "Self-Employed",
                "duration" => "Oct 2025 - Present",
                "description" => [
                    "Engineered customized API middleware integrating GPT endpoints for dynamic content generators.",
                    "Designed modern responsive frontends for local businesses incorporating local SEO best practices."
                ],
                "current" => true
            ]
        ],
        "education" => [
            [
                "degree" => "Bachelor of Engineering in Computer Science",
                "institution" => "Technical University",
                "duration" => "2022 - 2026",
                "grade" => "CGPA: 8.9 / 10.0"
            ]
        ],
        "certifications" => [
            [
                "name" => "Data Analysis with Python",
                "issuer" => "TechnoHacks EduTech",
                "date" => "Aug 2025",
                "credential_url" => "#"
            ],
            [
                "name" => "AI Web Applications Engineering",
                "issuer" => "DeepLearning.AI",
                "date" => "Jan 2026",
                "credential_url" => "#"
            ],
            [
                "name" => "Java Enterprise Architect",
                "issuer" => "Oracle",
                "date" => "Mar 2025",
                "credential_url" => "#"
            ]
        ],
        "testimonials" => [
            [
                "client_name" => "Amit Sharma",
                "position" => "Co-Founder, EduTech Solutions",
                "text" => "Sarthak delivered our Java campus module on time and co-authored a brilliant research paper explaining the architecture. Highly skilled engineering student!",
                "avatar_url" => ""
            ],
            [
                "client_name" => "Sarah Connor",
                "position" => "Product Lead, Innovate Labs",
                "text" => "His integration of LLMs with our internal web dashboards was flawless. Sarthak has a bright future in AI Web Development.",
                "avatar_url" => ""
            ]
        ]
    ];
}
