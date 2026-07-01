<?php
require_once 'config.php';

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION['admin_logged_in'] = false;
    unset($_SESSION['admin_logged_in']);
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Handle Login Form Submission
$login_error = '';
if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if ($username === ADMIN_USER && password_verify($password, ADMIN_PASS_HASH)) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $login_error = 'Invalid credentials. Please try again.';
    }
}

// Check authorization
$is_logged_in = $_SESSION['admin_logged_in'] ?? false;

// If not logged in, render the login page
if (!$is_logged_in):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Portfolio Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo"><i class="fas fa-brain"></i> PORTFOLIO ADMIN</div>
            <div class="login-subtitle">Sign in to update your developer profile</div>
            
            <?php if (!empty($login_error)): ?>
                <div class="admin-alert admin-alert-error" style="margin-bottom: 1.5rem; text-align: left;">
                    <i class="fas fa-triangle-exclamation"></i> <?php echo htmlspecialchars($login_error); ?>
                </div>
            <?php endif; ?>
            
            <form action="admin.php" method="POST">
                <div class="admin-form-group" style="text-align: left;">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="admin-form-control" placeholder="admin" required autofocus>
                </div>
                <div class="admin-form-group" style="text-align: left;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="admin-form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" name="login" class="admin-btn admin-btn-save" style="width: 100%; justify-content: center; margin-top: 1rem;">
                    <i class="fas fa-right-to-bracket"></i> Authenticate
                </button>
            </form>
        </div>
    </div>
</body>
</html>
<?php
exit;
endif;

// --- AUTHORIZED ACTIONS PAST THIS POINT ---

// Fetch current portfolio dataset
$data = get_portfolio_data();
$success_msg = '';
$error_msg = '';

// Handle POST submissions (Save/Update Content)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Save General Settings (Personal + About)
    if ($action === 'save_general') {
        // Update Personal Info
        $data['personal']['name'] = trim($_POST['name'] ?? '');
        $data['personal']['title'] = trim($_POST['title'] ?? '');
        
        $headline_roles = explode(',', $_POST['headline_roles'] ?? '');
        $data['personal']['headline_roles'] = array_map('trim', $headline_roles);
        
        $data['personal']['bio_short'] = trim($_POST['bio_short'] ?? '');
        $data['personal']['bio_long'] = trim($_POST['bio_long'] ?? '');
        $data['personal']['whatsapp_number'] = trim($_POST['whatsapp_number'] ?? '');
        $data['personal']['email'] = trim($_POST['email'] ?? '');
        $data['personal']['location'] = trim($_POST['location'] ?? '');
        $data['personal']['linkedin_url'] = trim($_POST['linkedin_url'] ?? '');
        $data['personal']['github_url'] = trim($_POST['github_url'] ?? '');
        
        // Update About Info
        $data['about']['career_summary'] = trim($_POST['career_summary'] ?? '');
        $data['about']['goals'] = trim($_POST['goals'] ?? '');
        
        $interests = explode(',', $_POST['interests'] ?? '');
        $data['about']['interests'] = array_filter(array_map('trim', $interests));
        
        // Update Core stats
        $stats = [];
        if (isset($_POST['stat_labels']) && isset($_POST['stat_values'])) {
            for ($i = 0; $i < count($_POST['stat_labels']); $i++) {
                if (!empty($_POST['stat_labels'][$i])) {
                    $stats[] = [
                        'label' => trim($_POST['stat_labels'][$i]),
                        'value' => trim($_POST['stat_values'][$i])
                    ];
                }
            }
        }
        $data['about']['core_stats'] = $stats;
        
        // Handle Profile Image Upload
        if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['profile_img']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['profile_img']['name'], PATHINFO_EXTENSION));
            if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                $new_profile_path = 'assets/uploads/profile_' . time() . '.' . $file_ext;
                if (move_uploaded_file($tmp_name, BASE_DIR . '/' . $new_profile_path)) {
                    $data['personal']['profile_image'] = $new_profile_path;
                }
            }
        }
        
        // Handle Resume Upload
        if (isset($_FILES['resume_file']) && $_FILES['resume_file']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['resume_file']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['resume_file']['name'], PATHINFO_EXTENSION));
            if ($file_ext === 'pdf') {
                $new_resume_path = 'assets/uploads/resume_' . time() . '.pdf';
                if (move_uploaded_file($tmp_name, BASE_DIR . '/' . $new_resume_path)) {
                    $data['personal']['resume_url'] = $new_resume_path;
                }
            } else {
                $error_msg = "Only PDF files are allowed for your Resume.";
            }
        }
        
        if (save_portfolio_data($data)) {
            $success_msg = 'General settings saved successfully!';
        } else {
            $error_msg = 'Failed to write changes to data.json.';
        }
    }
    
    // Save Services
    elseif ($action === 'save_services') {
        $services = [];
        if (isset($_POST['service_titles'])) {
            for ($i = 0; $i < count($_POST['service_titles']); $i++) {
                if (!empty($_POST['service_titles'][$i])) {
                    $services[] = [
                        'title' => trim($_POST['service_titles'][$i]),
                        'description' => trim($_POST['service_descriptions'][$i] ?? ''),
                        'icon' => trim($_POST['service_icons'][$i] ?? 'fas fa-code')
                    ];
                }
            }
        }
        $data['services'] = $services;
        if (save_portfolio_data($data)) {
            $success_msg = 'Services updated successfully!';
        } else {
            $error_msg = 'Failed to update services.';
        }
    }
    
    // Save Skills
    elseif ($action === 'save_skills') {
        $skills_posted = [];
        if (isset($_POST['skill_category'])) {
            foreach ($_POST['skill_category'] as $catName) {
                if (empty($catName)) continue;
                $catName = trim($catName);
                if (!isset($skills_posted[$catName])) {
                    $skills_posted[$catName] = [];
                }
            }
            
            if (isset($_POST['skill_name']) && isset($_POST['skill_level']) && isset($_POST['skill_cat_ref']) && isset($_POST['skill_icon'])) {
                for ($i = 0; $i < count($_POST['skill_name']); $i++) {
                    $sName = trim($_POST['skill_name'][$i]);
                    $sLevel = intval($_POST['skill_level'][$i]);
                    $sCat = trim($_POST['skill_cat_ref'][$i]);
                    $sIcon = trim($_POST['skill_icon'][$i]);
                    
                    if (!empty($sName) && isset($skills_posted[$sCat])) {
                        $skills_posted[$sCat][] = [
                            'name' => $sName,
                            'level' => $sLevel,
                            'icon_class' => $sIcon
                        ];
                    }
                }
            }
        }
        
        $skills_formatted = [];
        foreach ($skills_posted as $category => $items) {
            $skills_formatted[] = [
                'category' => $category,
                'items' => $items
            ];
        }
        
        $data['skills'] = $skills_formatted;
        if (save_portfolio_data($data)) {
            $success_msg = 'Skills config saved successfully!';
        } else {
            $error_msg = 'Failed to save skills.';
        }
    }
    
    // Save Projects
    elseif ($action === 'save_projects') {
        $projects_array = $data['projects'];
        $proj_id = $_POST['project_id'] ?? '';
        
        $proj_data = [
            'id' => $proj_id ?: 'proj-' . time(),
            'title' => trim($_POST['project_title'] ?? ''),
            'description' => trim($_POST['project_description'] ?? ''),
            'technologies' => array_filter(array_map('trim', explode(',', $_POST['project_technologies'] ?? ''))),
            'demo_url' => trim($_POST['project_demo'] ?? '#'),
            'github_url' => trim($_POST['project_github'] ?? '#'),
            'category' => trim($_POST['project_category'] ?? 'Web Dev'),
            'date_created' => trim($_POST['project_date'] ?? date('Y-m-d'))
        ];
        
        // Find existing project image URL if editing
        $existing_img = '';
        if (!empty($proj_id)) {
            foreach ($projects_array as $p) {
                if ($p['id'] === $proj_id) {
                    $existing_img = $p['image_url'];
                    break;
                }
            }
        }
        $proj_data['image_url'] = $existing_img ?: 'https://placehold.co/600x400/121226/ffffff?text=Project';
        
        // Handle Project Image Upload
        if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['project_image']['tmp_name'];
            $file_ext = strtolower(pathinfo($_FILES['project_image']['name'], PATHINFO_EXTENSION));
            if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                $new_proj_name = 'proj_' . uniqid() . '.' . $file_ext;
                if (move_uploaded_file($tmp_name, PROJECT_UPLOAD_DIR . '/' . $new_proj_name)) {
                    $proj_data['image_url'] = 'assets/uploads/projects/' . $new_proj_name;
                }
            }
        }
        
        // Insert or Update in array
        $found = false;
        if (!empty($proj_id)) {
            foreach ($projects_array as $idx => $p) {
                if ($p['id'] === $proj_id) {
                    $projects_array[$idx] = $proj_data;
                    $found = true;
                    break;
                }
            }
        }
        
        if (!$found) {
            $projects_array[] = $proj_data;
        }
        
        $data['projects'] = $projects_array;
        if (save_portfolio_data($data)) {
            $success_msg = 'Project saved successfully!';
        } else {
            $error_msg = 'Failed to save project.';
        }
    }
    
    // Delete Project
    elseif ($action === 'delete_project') {
        $proj_id = $_POST['project_id'] ?? '';
        $projects_array = $data['projects'];
        $filtered_projects = [];
        
        foreach ($projects_array as $p) {
            if ($p['id'] !== $proj_id) {
                $filtered_projects[] = $p;
            } else {
                // Optionally delete physical image from disk
                if (strpos($p['image_url'], 'assets/uploads/projects/') !== false && file_exists(BASE_DIR . '/' . $p['image_url'])) {
                    unlink(BASE_DIR . '/' . $p['image_url']);
                }
            }
        }
        
        $data['projects'] = $filtered_projects;
        if (save_portfolio_data($data)) {
            $success_msg = 'Project deleted successfully!';
        } else {
            $error_msg = 'Failed to delete project.';
        }
    }
    
    // Save Experience Timeline
    elseif ($action === 'save_experience') {
        $experience_list = [];
        if (isset($_POST['exp_title'])) {
            for ($i = 0; $i < count($_POST['exp_title']); $i++) {
                if (!empty($_POST['exp_title'][$i])) {
                    $desc_points = explode("\n", $_POST['exp_desc'][$i] ?? '');
                    $desc_points = array_filter(array_map('trim', $desc_points));
                    
                    $experience_list[] = [
                        'job_title' => trim($_POST['exp_title'][$i]),
                        'company' => trim($_POST['exp_company'][$i]),
                        'duration' => trim($_POST['exp_duration'][$i]),
                        'description' => array_values($desc_points),
                        'current' => isset($_POST['exp_current'][$i]) ? true : false
                    ];
                }
            }
        }
        $data['experience'] = $experience_list;
        if (save_portfolio_data($data)) {
            $success_msg = 'Experience timeline updated successfully!';
        } else {
            $error_msg = 'Failed to save experience timeline.';
        }
    }
    
    // Save Education & Certifications
    elseif ($action === 'save_education_certs') {
        // Handle Education
        $edu_list = [];
        if (isset($_POST['edu_degree'])) {
            for ($i = 0; $i < count($_POST['edu_degree']); $i++) {
                if (!empty($_POST['edu_degree'][$i])) {
                    $edu_list[] = [
                        'degree' => trim($_POST['edu_degree'][$i]),
                        'institution' => trim($_POST['edu_inst'][$i]),
                        'duration' => trim($_POST['edu_duration'][$i]),
                        'grade' => trim($_POST['edu_grade'][$i])
                    ];
                }
            }
        }
        $data['education'] = $edu_list;
        
        // Handle Certifications
        $cert_list = [];
        if (isset($_POST['cert_name'])) {
            for ($i = 0; $i < count($_POST['cert_name']); $i++) {
                if (!empty($_POST['cert_name'][$i])) {
                    $cert_list[] = [
                        'name' => trim($_POST['cert_name'][$i]),
                        'issuer' => trim($_POST['cert_issuer'][$i]),
                        'date' => trim($_POST['cert_date'][$i]),
                        'credential_url' => trim($_POST['cert_url'][$i] ?? '#')
                    ];
                }
            }
        }
        $data['certifications'] = $cert_list;
        
        if (save_portfolio_data($data)) {
            $success_msg = 'Education and Certifications updated successfully!';
        } else {
            $error_msg = 'Failed to save education and certifications.';
        }
    }
    
    // Save Testimonials
    elseif ($action === 'save_testimonials') {
        $testimonials_list = [];
        if (isset($_POST['client_name'])) {
            for ($i = 0; $i < count($_POST['client_name']); $i++) {
                if (!empty($_POST['client_name'][$i])) {
                    $testimonials_list[] = [
                        'client_name' => trim($_POST['client_name'][$i]),
                        'position' => trim($_POST['client_role'][$i]),
                        'text' => trim($_POST['client_text'][$i]),
                        'avatar_url' => trim($_POST['client_avatar'][$i] ?? '')
                    ];
                }
            }
        }
        $data['testimonials'] = $testimonials_list;
        if (save_portfolio_data($data)) {
            $success_msg = 'Testimonials saved successfully!';
        } else {
            $error_msg = 'Failed to save testimonials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Portfolio CMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-body">

    <!-- Admin Navbar -->
    <nav class="admin-navbar">
        <div class="admin-nav-container">
            <div class="admin-brand">
                <i class="fas fa-brain" style="color: var(--accent-admin);"></i> PORTFOLIO CMS <span>v1.0</span>
            </div>
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <span style="font-size: 0.9rem; color: var(--text-admin-secondary);">Logged in as <strong><?php echo htmlspecialchars(ADMIN_USER); ?></strong></span>
                <a href="admin.php?action=logout" class="admin-logout-btn"><i class="fas fa-power-off"></i> Logout</a>
            </div>
        </div>
    </nav>

    <!-- Admin Main -->
    <main class="admin-main">
        <div class="admin-header-row">
            <h1 class="admin-title">Dashboard</h1>
            <a href="index.php" target="_blank" class="admin-view-site"><i class="fas fa-external-link-alt"></i> View Portfolio Website</a>
        </div>

        <!-- Alert Banners -->
        <?php if (!empty($success_msg)): ?>
            <div class="admin-alert admin-alert-success">
                <i class="fas fa-circle-check"></i> <?php echo htmlspecialchars($success_msg); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_msg)): ?>
            <div class="admin-alert admin-alert-error">
                <i class="fas fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <!-- Tabs Nav -->
        <div class="admin-tabs-nav">
            <button class="admin-tab-btn active" data-tab="general"><i class="fas fa-user-gear"></i> General Info</button>
            <button class="admin-tab-btn" data-tab="skills"><i class="fas fa-laptop-code"></i> Tech Skills</button>
            <button class="admin-tab-btn" data-tab="projects"><i class="fas fa-folder-open"></i> Projects</button>
            <button class="admin-tab-btn" data-tab="experience"><i class="fas fa-briefcase"></i> Experience</button>
            <button class="admin-tab-btn" data-tab="education"><i class="fas fa-graduation-cap"></i> Edu & Certs</button>
            <button class="admin-tab-btn" data-tab="services"><i class="fas fa-handshake"></i> Services</button>
            <button class="admin-tab-btn" data-tab="testimonials"><i class="fas fa-quote-right"></i> Testimonials</button>
        </div>

        <!-- 1. General Tab -->
        <div class="admin-tab-content active" id="general">
            <form action="admin.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_general">
                
                <div class="admin-grid-2">
                    <div class="admin-card">
                        <div class="admin-card-title">Personal Settings</div>
                        <div class="admin-form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="admin-form-control" value="<?php echo htmlspecialchars($personal['name']); ?>" required>
                        </div>
                        <div class="admin-form-group">
                            <label for="title">Headline Title</label>
                            <input type="text" id="title" name="title" class="admin-form-control" value="<?php echo htmlspecialchars($personal['title']); ?>" required>
                        </div>
                        <div class="admin-form-group">
                            <label for="headline_roles">Animated Roles (Comma separated list)</label>
                            <input type="text" id="headline_roles" name="headline_roles" class="admin-form-control" value="<?php echo htmlspecialchars(implode(', ', $personal['headline_roles'])); ?>" required>
                        </div>
                        
                        <div class="admin-grid-2">
                            <div class="admin-form-group">
                                <label for="profile_img">Change Profile Image</label>
                                <div class="admin-file-upload-row">
                                    <img src="<?php echo htmlspecialchars($personal['profile_image']); ?>" class="admin-preview-thumbnail" alt="profile thumbnail">
                                    <input type="file" id="profile_img" name="profile_img" class="admin-form-control" style="padding: 0.5rem;" accept="image/*">
                                </div>
                            </div>
                            <div class="admin-form-group">
                                <label for="resume_file">Upload New Resume (PDF Only)</label>
                                <input type="file" id="resume_file" name="resume_file" class="admin-form-control" style="padding: 0.5rem;" accept="application/pdf">
                            </div>
                        </div>
                    </div>
                    
                    <div class="admin-card">
                        <div class="admin-card-title">Contact & Social Links</div>
                        <div class="admin-grid-2">
                            <div class="admin-form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" class="admin-form-control" value="<?php echo htmlspecialchars($personal['email']); ?>" required>
                            </div>
                            <div class="admin-form-group">
                                <label for="whatsapp_number">WhatsApp Number</label>
                                <input type="text" id="whatsapp_number" name="whatsapp_number" class="admin-form-control" value="<?php echo htmlspecialchars($personal['whatsapp_number']); ?>" required>
                            </div>
                        </div>
                        <div class="admin-form-group">
                            <label for="location">Location</label>
                            <input type="text" id="location" name="location" class="admin-form-control" value="<?php echo htmlspecialchars($personal['location']); ?>" required>
                        </div>
                        <div class="admin-form-group">
                            <label for="linkedin_url">LinkedIn URL</label>
                            <input type="url" id="linkedin_url" name="linkedin_url" class="admin-form-control" value="<?php echo htmlspecialchars($personal['linkedin_url']); ?>">
                        </div>
                        <div class="admin-form-group">
                            <label for="github_url">GitHub URL</label>
                            <input type="url" id="github_url" name="github_url" class="admin-form-control" value="<?php echo htmlspecialchars($personal['github_url']); ?>">
                        </div>
                    </div>
                </div>
                
                <div class="admin-card">
                    <div class="admin-card-title">Biography details</div>
                    <div class="admin-form-group">
                        <label for="bio_short">Short Bio (Shows in Hero / SEO metas)</label>
                        <textarea id="bio_short" name="bio_short" class="admin-form-control" rows="3" required><?php echo htmlspecialchars($personal['bio_short']); ?></textarea>
                    </div>
                    <div class="admin-form-group">
                        <label for="bio_long">Detailed About Bio</label>
                        <textarea id="bio_long" name="bio_long" class="admin-form-control" rows="5" required><?php echo htmlspecialchars($personal['bio_long']); ?></textarea>
                    </div>
                    <div class="admin-form-group">
                        <label for="career_summary">Career Summary</label>
                        <textarea id="career_summary" name="career_summary" class="admin-form-control" rows="3"><?php echo htmlspecialchars($about['career_summary']); ?></textarea>
                    </div>
                    <div class="admin-form-group">
                        <label for="goals">Core Professional Goals</label>
                        <textarea id="goals" name="goals" class="admin-form-control" rows="2"><?php echo htmlspecialchars($about['goals']); ?></textarea>
                    </div>
                    <div class="admin-form-group">
                        <label for="interests">Interests & Hobbies (Comma separated)</label>
                        <input type="text" id="interests" name="interests" class="admin-form-control" value="<?php echo htmlspecialchars(implode(', ', $about['interests'])); ?>">
                    </div>
                </div>
                
                <!-- Core Stats Section inside general -->
                <div class="admin-card">
                    <div class="admin-card-title">
                        Core Statistics (Bento Grid)
                        <button type="button" class="admin-btn admin-btn-add" id="add-stat-row"><i class="fas fa-plus"></i> Add Stat</button>
                    </div>
                    
                    <div id="stats-rows-container">
                        <?php foreach ($about['core_stats'] as $stat): ?>
                            <div class="admin-grid-2 admin-form-group" style="background: var(--bg-admin-primary); padding: 1rem; border-radius: 8px; border: 1px solid var(--border-admin); position: relative; margin-bottom: 1rem;">
                                <div>
                                    <label>Stat Metric Label</label>
                                    <input type="text" name="stat_labels[]" class="admin-form-control" value="<?php echo htmlspecialchars($stat['label']); ?>" required>
                                </div>
                                <div style="display: flex; align-items: flex-end; gap: 1rem;">
                                    <div style="flex: 1;">
                                        <label>Stat Numeric/Text Value (e.g. 12+, 8)</label>
                                        <input type="text" name="stat_values[]" class="admin-form-control" value="<?php echo htmlspecialchars($stat['value']); ?>" required>
                                    </div>
                                    <button type="button" class="admin-btn admin-btn-delete remove-row-btn" style="height: 42px;"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div style="text-align: right; margin-top: 1rem;">
                    <button type="submit" class="admin-btn admin-btn-save"><i class="fas fa-floppy-disk"></i> Save General Details</button>
                </div>
            </form>
        </div>

        <!-- 2. Skills Tab -->
        <div class="admin-tab-content" id="skills">
            <form action="admin.php" method="POST">
                <input type="hidden" name="action" value="save_skills">
                
                <div class="admin-card">
                    <div class="admin-card-title">
                        Manage Skill Categories
                        <button type="button" class="admin-btn admin-btn-add" id="add-skill-category-btn"><i class="fas fa-plus"></i> Add Category</button>
                    </div>
                    
                    <div id="skills-categories-container">
                        <?php foreach ($skills as $catIdx => $categoryData): ?>
                            <div class="skills-category-block" style="background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
                                <div class="admin-form-group" style="display: flex; gap: 1rem; align-items: flex-end;">
                                    <div style="flex: 1;">
                                        <label>Category Title</label>
                                        <input type="text" name="skill_category[]" class="admin-form-control skill-cat-title-input" value="<?php echo htmlspecialchars($categoryData['category']); ?>" required>
                                    </div>
                                    <button type="button" class="admin-btn admin-btn-add add-skill-item-btn"><i class="fas fa-plus"></i> Add Skill Name</button>
                                    <button type="button" class="admin-btn admin-btn-delete remove-cat-block-btn"><i class="fas fa-trash"></i> Delete Category</button>
                                </div>
                                
                                <div class="skills-items-container" style="margin-top: 1rem; border-top: 1px dashed var(--border-admin); padding-top: 1rem;">
                                    <h4 style="font-size: 0.9rem; color: var(--text-admin-secondary); margin-bottom: 0.8rem;">Skills inside this Category:</h4>
                                    <?php foreach ($categoryData['items'] as $skill): ?>
                                        <div class="admin-grid-2 skill-item-row" style="background: var(--bg-admin-secondary); padding: 0.8rem; border-radius: 8px; border: 1px solid var(--border-admin); margin-bottom: 0.8rem; display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                                            <input type="hidden" name="skill_cat_ref[]" class="skill-cat-ref" value="<?php echo htmlspecialchars($categoryData['category']); ?>">
                                            
                                            <div style="flex: 2; min-width: 150px;">
                                                <label style="font-size: 0.75rem;">Skill Name</label>
                                                <input type="text" name="skill_name[]" class="admin-form-control" value="<?php echo htmlspecialchars($skill['name']); ?>" required>
                                            </div>
                                            <div style="flex: 1; min-width: 100px;">
                                                <label style="font-size: 0.75rem;">Level (%)</label>
                                                <input type="number" name="skill_level[]" class="admin-form-control" value="<?php echo htmlspecialchars($skill['level']); ?>" min="0" max="100" required>
                                            </div>
                                            <div style="flex: 2; min-width: 150px;">
                                                <label style="font-size: 0.75rem;">Icon Class (FontAwesome/Devicon)</label>
                                                <input type="text" name="skill_icon[]" class="admin-form-control" value="<?php echo htmlspecialchars($skill['icon_class']); ?>" placeholder="devicon-java-plain colored" required>
                                            </div>
                                            <button type="button" class="admin-btn admin-btn-delete remove-skill-row-btn" style="margin-top: 1.2rem; padding: 0.6rem;"><i class="fas fa-trash"></i></button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div style="text-align: right; margin-top: 1rem;">
                    <button type="submit" class="admin-btn admin-btn-save"><i class="fas fa-floppy-disk"></i> Save Skills Configurations</button>
                </div>
            </form>
        </div>

        <!-- 3. Projects Tab -->
        <div class="admin-tab-content" id="projects">
            <div class="admin-card">
                <div class="admin-card-title">
                    Project Work Showcase
                    <button type="button" class="admin-btn admin-btn-save" id="open-add-project-modal"><i class="fas fa-plus"></i> Add Project</button>
                </div>
                
                <div class="admin-list-container">
                    <?php if (empty($projects)): ?>
                        <div style="text-align:center; padding: 2rem; color: var(--text-admin-secondary);">No projects added yet. Click "Add Project" above.</div>
                    <?php else: ?>
                        <?php foreach ($projects as $project): ?>
                            <div class="admin-list-item">
                                <div class="admin-list-info">
                                    <img src="<?php echo htmlspecialchars($project['image_url']); ?>" alt="thumbnail" style="width: 70px; height: 50px; border-radius: 5px; object-fit: cover;">
                                    <div>
                                        <div class="admin-list-title"><?php echo htmlspecialchars($project['title']); ?></div>
                                        <div class="admin-list-subtitle">Category: <strong><?php echo htmlspecialchars($project['category']); ?></strong> | Technologies: <?php echo htmlspecialchars(implode(', ', $project['technologies'])); ?></div>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="admin-btn edit-project-btn" 
                                            data-id="<?php echo htmlspecialchars($project['id']); ?>"
                                            data-title="<?php echo htmlspecialchars($project['title']); ?>"
                                            data-description="<?php echo htmlspecialchars($project['description']); ?>"
                                            data-category="<?php echo htmlspecialchars($project['category']); ?>"
                                            data-date="<?php echo htmlspecialchars($project['date_created']); ?>"
                                            data-technologies="<?php echo htmlspecialchars(implode(', ', $project['technologies'])); ?>"
                                            data-demo="<?php echo htmlspecialchars($project['demo_url']); ?>"
                                            data-github="<?php echo htmlspecialchars($project['github_url']); ?>"
                                            style="background: rgba(139, 92, 246, 0.1); color: #a78bfa; border: 1px solid rgba(139, 92, 246, 0.2); font-size:0.8rem; padding: 0.5rem 1rem; border-radius:8px;">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    
                                    <form action="admin.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                        <input type="hidden" name="action" value="delete_project">
                                        <input type="hidden" name="project_id" value="<?php echo htmlspecialchars($project['id']); ?>">
                                        <button type="submit" class="admin-btn-delete"><i class="fas fa-trash"></i> Delete</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 4. Experience Tab -->
        <div class="admin-tab-content" id="experience">
            <form action="admin.php" method="POST">
                <input type="hidden" name="action" value="save_experience">
                
                <div class="admin-card">
                    <div class="admin-card-title">
                        Work Experience Timeline
                        <button type="button" class="admin-btn admin-btn-add" id="add-experience-row"><i class="fas fa-plus"></i> Add Work Frame</button>
                    </div>
                    
                    <div id="experience-rows-container">
                        <?php if (empty($experience)): ?>
                            <div id="no-experience-warning" style="text-align:center; padding:2rem; color: var(--text-admin-secondary);">No work experiences yet. Click "Add Work Frame".</div>
                        <?php else: ?>
                            <?php foreach ($experience as $expIndex => $exp): ?>
                                <div class="experience-block-item" style="background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;">
                                    <div class="admin-grid-2">
                                        <div class="admin-form-group">
                                            <label>Job/Position Title</label>
                                            <input type="text" name="exp_title[]" class="admin-form-control" value="<?php echo htmlspecialchars($exp['job_title']); ?>" required>
                                        </div>
                                        <div class="admin-form-group">
                                            <label>Company/Institution</label>
                                            <input type="text" name="exp_company[]" class="admin-form-control" value="<?php echo htmlspecialchars($exp['company']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="admin-grid-2">
                                        <div class="admin-form-group">
                                            <label>Duration / Timeframe (e.g. Jun 2025 - Present)</label>
                                            <input type="text" name="exp_duration[]" class="admin-form-control" value="<?php echo htmlspecialchars($exp['duration']); ?>" required>
                                        </div>
                                        <div class="admin-form-group" style="display: flex; align-items: center; margin-top: 1.5rem;">
                                            <input type="checkbox" name="exp_current[<?php echo $expIndex; ?>]" id="current_chk_<?php echo $expIndex; ?>" style="width: 20px; height: 20px; cursor: pointer;" <?php echo $exp['current'] ? 'checked' : ''; ?>>
                                            <label for="current_chk_<?php echo $expIndex; ?>" style="margin-bottom: 0; margin-left: 10px; cursor: pointer;">This is my current role</label>
                                        </div>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Job Description Points (One point per line)</label>
                                        <textarea name="exp_desc[]" class="admin-form-control" rows="4" placeholder="Managed deployment scripts&#10;Analyzed monthly inventory targets" required><?php echo htmlspecialchars(implode("\n", $exp['description'])); ?></textarea>
                                    </div>
                                    <button type="button" class="admin-btn admin-btn-delete remove-experience-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i> Remove Block</button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div style="text-align: right; margin-top: 1rem;">
                    <button type="submit" class="admin-btn admin-btn-save"><i class="fas fa-floppy-disk"></i> Save Experience Timeline</button>
                </div>
            </form>
        </div>

        <!-- 5. Education & Certifications Tab -->
        <div class="admin-tab-content" id="education">
            <form action="admin.php" method="POST">
                <input type="hidden" name="action" value="save_education_certs">
                
                <div class="admin-card">
                    <div class="admin-card-title">
                        Academic Details
                        <button type="button" class="admin-btn admin-btn-add" id="add-education-row"><i class="fas fa-plus"></i> Add Education</button>
                    </div>
                    
                    <div id="education-rows-container">
                        <?php foreach ($education as $edu): ?>
                            <div class="education-block-item" style="background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;">
                                <div class="admin-grid-2">
                                    <div class="admin-form-group">
                                        <label>Degree / Qualification</label>
                                        <input type="text" name="edu_degree[]" class="admin-form-control" value="<?php echo htmlspecialchars($edu['degree']); ?>" required>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Institution / University Name</label>
                                        <input type="text" name="edu_inst[]" class="admin-form-control" value="<?php echo htmlspecialchars($edu['institution']); ?>" required>
                                    </div>
                                </div>
                                <div class="admin-grid-2">
                                    <div class="admin-form-group">
                                        <label>Duration Timeframe (e.g. 2022 - 2026)</label>
                                        <input type="text" name="edu_duration[]" class="admin-form-control" value="<?php echo htmlspecialchars($edu['duration']); ?>" required>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>GPA / Grade status</label>
                                        <input type="text" name="edu_grade[]" class="admin-form-control" value="<?php echo htmlspecialchars($edu['grade']); ?>" required>
                                    </div>
                                </div>
                                <button type="button" class="admin-btn admin-btn-delete remove-edu-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="admin-card">
                    <div class="admin-card-title">
                        Certifications & Accreditations
                        <button type="button" class="admin-btn admin-btn-add" id="add-certification-row"><i class="fas fa-plus"></i> Add Certification</button>
                    </div>
                    
                    <div id="certification-rows-container">
                        <?php foreach ($certifications as $cert): ?>
                            <div class="cert-block-item" style="background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;">
                                <div class="admin-grid-2">
                                    <div class="admin-form-group">
                                        <label>Certification Name</label>
                                        <input type="text" name="cert_name[]" class="admin-form-control" value="<?php echo htmlspecialchars($cert['name']); ?>" required>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Issuer / Provider</label>
                                        <input type="text" name="cert_issuer[]" class="admin-form-control" value="<?php echo htmlspecialchars($cert['issuer']); ?>" required>
                                    </div>
                                </div>
                                <div class="admin-grid-2">
                                    <div class="admin-form-group">
                                        <label>Date Issued</label>
                                        <input type="text" name="cert_date[]" class="admin-form-control" value="<?php echo htmlspecialchars($cert['date']); ?>" required>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Verification URL</label>
                                        <input type="text" name="cert_url[]" class="admin-form-control" value="<?php echo htmlspecialchars($cert['credential_url']); ?>" placeholder="https://credential-hub.com/verify/123">
                                    </div>
                                </div>
                                <button type="button" class="admin-btn admin-btn-delete remove-cert-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div style="text-align: right; margin-top: 1rem;">
                    <button type="submit" class="admin-btn admin-btn-save"><i class="fas fa-floppy-disk"></i> Save Academics & Certs</button>
                </div>
            </form>
        </div>

        <!-- 6. Services Tab -->
        <div class="admin-tab-content" id="services">
            <form action="admin.php" method="POST">
                <input type="hidden" name="action" value="save_services">
                
                <div class="admin-card">
                    <div class="admin-card-title">
                        Services Provided
                        <button type="button" class="admin-btn admin-btn-add" id="add-service-row"><i class="fas fa-plus"></i> Add Service</button>
                    </div>
                    
                    <div id="services-rows-container">
                        <?php foreach ($services as $serv): ?>
                            <div class="service-block-item" style="background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;">
                                <div class="admin-grid-2">
                                    <div class="admin-form-group">
                                        <label>Service Title</label>
                                        <input type="text" name="service_titles[]" class="admin-form-control" value="<?php echo htmlspecialchars($serv['title']); ?>" required>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>FontAwesome Icon Class (e.g. fas fa-brain)</label>
                                        <input type="text" name="service_icons[]" class="admin-form-control" value="<?php echo htmlspecialchars($serv['icon']); ?>" required>
                                    </div>
                                </div>
                                <div class="admin-form-group">
                                    <label>Description Details</label>
                                    <textarea name="service_descriptions[]" class="admin-form-control" rows="3" required><?php echo htmlspecialchars($serv['description']); ?></textarea>
                                </div>
                                <button type="button" class="admin-btn admin-btn-delete remove-service-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div style="text-align: right; margin-top: 1rem;">
                    <button type="submit" class="admin-btn admin-btn-save"><i class="fas fa-floppy-disk"></i> Save Services</button>
                </div>
            </form>
        </div>

        <!-- 7. Testimonials Tab -->
        <div class="admin-tab-content" id="testimonials">
            <form action="admin.php" method="POST">
                <input type="hidden" name="action" value="save_testimonials">
                
                <div class="admin-card">
                    <div class="admin-card-title">
                        Client Testimonials
                        <button type="button" class="admin-btn admin-btn-add" id="add-testimonial-row"><i class="fas fa-plus"></i> Add Testimonial</button>
                    </div>
                    
                    <div id="testimonials-rows-container">
                        <?php foreach ($testimonials as $t): ?>
                            <div class="testimonial-block-item" style="background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;">
                                <div class="admin-grid-2">
                                    <div class="admin-form-group">
                                        <label>Client Name</label>
                                        <input type="text" name="client_name[]" class="admin-form-control" value="<?php echo htmlspecialchars($t['client_name']); ?>" required>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Position / Company Details (e.g. CEO, XYZ Corp)</label>
                                        <input type="text" name="client_role[]" class="admin-form-control" value="<?php echo htmlspecialchars($t['position']); ?>" required>
                                    </div>
                                </div>
                                <div class="admin-form-group">
                                    <label>Avatar image URL (Optional)</label>
                                    <input type="text" name="client_avatar[]" class="admin-form-control" value="<?php echo htmlspecialchars($t['avatar_url']); ?>" placeholder="https://images.unsplash.com/photo-1234">
                                </div>
                                <div class="admin-form-group">
                                    <label>Recommendation text</label>
                                    <textarea name="client_text[]" class="admin-form-control" rows="4" required><?php echo htmlspecialchars($t['text']); ?></textarea>
                                </div>
                                <button type="button" class="admin-btn admin-btn-delete remove-testimonial-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div style="text-align: right; margin-top: 1rem;">
                    <button type="submit" class="admin-btn admin-btn-save"><i class="fas fa-floppy-disk"></i> Save Testimonials</button>
                </div>
            </form>
        </div>
    </main>

    <!-- Project Edit/Add Modal Overlay -->
    <div class="admin-modal" id="project-modal">
        <div class="admin-modal-content">
            <div class="admin-modal-header">
                <h3 class="admin-modal-title" id="project-modal-title">Add Project</h3>
                <button class="admin-modal-close" id="close-project-modal">&times;</button>
            </div>
            
            <form action="admin.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_projects">
                <input type="hidden" name="project_id" id="modal-project-id" value="">
                
                <div class="admin-form-group">
                    <label for="project_title">Project Title</label>
                    <input type="text" id="project_title" name="project_title" class="admin-form-control" required>
                </div>
                
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label for="project_category">Category</label>
                        <select id="project_category" name="project_category" class="admin-form-control">
                            <option value="Web Dev">Web Dev</option>
                            <option value="AI Tools">AI Tools</option>
                            <option value="Data Analysis">Data Analysis</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="admin-form-group">
                        <label for="project_date">Date Created</label>
                        <input type="date" id="project_date" name="project_date" class="admin-form-control" required>
                    </div>
                </div>
                
                <div class="admin-form-group">
                    <label for="project_description">Description Details</label>
                    <textarea id="project_description" name="project_description" class="admin-form-control" rows="4" required></textarea>
                </div>
                
                <div class="admin-form-group">
                    <label for="project_technologies">Technologies (Comma separated list)</label>
                    <input type="text" id="project_technologies" name="project_technologies" class="admin-form-control" placeholder="Java, JSP, MySQL" required>
                </div>
                
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label for="project_demo">Live Demo URL</label>
                        <input type="text" id="project_demo" name="project_demo" class="admin-form-control" placeholder="#">
                    </div>
                    <div class="admin-form-group">
                        <label for="project_github">GitHub Repository URL</label>
                        <input type="text" id="project_github" name="project_github" class="admin-form-control" placeholder="#">
                    </div>
                </div>
                
                <div class="admin-form-group">
                    <label for="project_image">Upload Project Display Image</label>
                    <input type="file" id="project_image" name="project_image" class="admin-form-control" accept="image/*" style="padding: 0.5rem;">
                    <p style="font-size: 0.75rem; color: var(--text-admin-secondary); margin-top: 0.3rem;">Leave empty when editing to keep current image</p>
                </div>
                
                <div class="admin-modal-footer">
                    <button type="button" class="admin-btn" id="cancel-project-modal" style="background: rgba(255,255,255,0.05); color: var(--text-admin-primary);">Cancel</button>
                    <button type="submit" class="admin-btn admin-btn-save"><i class="fas fa-save"></i> Save Project</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Admin Script -->
    <script src="assets/js/admin.js"></script>
</body>
</html>
