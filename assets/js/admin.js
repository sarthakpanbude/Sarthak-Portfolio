/**
 * Sarthak Portfolio - Admin Panel Management JS
 * Manages tab switching, modal operations, and dynamically growing form arrays.
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Tab Switching System (with storage persistence)
    const tabButtons = document.querySelectorAll('.admin-tab-btn');
    const tabContents = document.querySelectorAll('.admin-tab-content');
    
    const activateTab = (tabId) => {
        tabButtons.forEach(btn => {
            if (btn.dataset.tab === tabId) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        
        tabContents.forEach(content => {
            if (content.getAttribute('id') === tabId) {
                content.classList.add('active');
            } else {
                content.classList.remove('active');
            }
        });
        
        localStorage.setItem('admin_active_tab', tabId);
    };

    // Load persisted tab or default to 'general'
    const persistedTab = localStorage.getItem('admin_active_tab') || 'general';
    activateTab(persistedTab);

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            activateTab(btn.dataset.tab);
        });
    });

    // Helper for Event Delegation to remove dynamic rows
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-row-btn') || e.target.closest('.remove-row-btn')) {
            const btn = e.target.classList.contains('remove-row-btn') ? e.target : e.target.closest('.remove-row-btn');
            btn.parentElement.parentElement.remove();
        }
        else if (e.target.classList.contains('remove-skill-row-btn') || e.target.closest('.remove-skill-row-btn')) {
            const btn = e.target.classList.contains('remove-skill-row-btn') ? e.target : e.target.closest('.remove-skill-row-btn');
            btn.parentElement.remove();
        }
        else if (e.target.classList.contains('remove-cat-block-btn') || e.target.closest('.remove-cat-block-btn')) {
            if (confirm('Are you sure you want to delete this skill category and all its skills?')) {
                const btn = e.target.classList.contains('remove-cat-block-btn') ? e.target : e.target.closest('.remove-cat-block-btn');
                btn.closest('.skills-category-block').remove();
            }
        }
        else if (e.target.classList.contains('remove-experience-btn') || e.target.closest('.remove-experience-btn')) {
            if (confirm('Are you sure you want to delete this experience block?')) {
                const btn = e.target.classList.contains('remove-experience-btn') ? e.target : e.target.closest('.remove-experience-btn');
                btn.closest('.experience-block-item').remove();
            }
        }
        else if (e.target.classList.contains('remove-edu-btn') || e.target.closest('.remove-edu-btn')) {
            const btn = e.target.classList.contains('remove-edu-btn') ? e.target : e.target.closest('.remove-edu-btn');
            btn.closest('.education-block-item').remove();
        }
        else if (e.target.classList.contains('remove-cert-btn') || e.target.closest('.remove-cert-btn')) {
            const btn = e.target.classList.contains('remove-cert-btn') ? e.target : e.target.closest('.remove-cert-btn');
            btn.closest('.cert-block-item').remove();
        }
        else if (e.target.classList.contains('remove-service-btn') || e.target.closest('.remove-service-btn')) {
            const btn = e.target.classList.contains('remove-service-btn') ? e.target : e.target.closest('.remove-service-btn');
            btn.closest('.service-block-item').remove();
        }
        else if (e.target.classList.contains('remove-testimonial-btn') || e.target.closest('.remove-testimonial-btn')) {
            const btn = e.target.classList.contains('remove-testimonial-btn') ? e.target : e.target.closest('.remove-testimonial-btn');
            btn.closest('.testimonial-block-item').remove();
        }
    });

    // 2. Add Stat Row
    const addStatBtn = document.getElementById('add-stat-row');
    const statsContainer = document.getElementById('stats-rows-container');
    if (addStatBtn && statsContainer) {
        addStatBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'admin-grid-2 admin-form-group';
            row.style = 'background: var(--bg-admin-primary); padding: 1rem; border-radius: 8px; border: 1px solid var(--border-admin); position: relative; margin-bottom: 1rem;';
            row.innerHTML = `
                <div>
                    <label>Stat Metric Label</label>
                    <input type="text" name="stat_labels[]" class="admin-form-control" placeholder="Projects Done" required>
                </div>
                <div style="display: flex; align-items: flex-end; gap: 1rem;">
                    <div style="flex: 1;">
                        <label>Stat Numeric/Text Value</label>
                        <input type="text" name="stat_values[]" class="admin-form-control" placeholder="25+" required>
                    </div>
                    <button type="button" class="admin-btn admin-btn-delete remove-row-btn" style="height: 42px;"><i class="fas fa-trash"></i></button>
                </div>
            `;
            statsContainer.appendChild(row);
        });
    }

    // 3. Dynamic Skills Category and Items Manager
    const addCatBtn = document.getElementById('add-skill-category-btn');
    const skillsContainer = document.getElementById('skills-categories-container');
    
    if (addCatBtn && skillsContainer) {
        // Add Category Block
        addCatBtn.addEventListener('click', () => {
            const block = document.createElement('div');
            block.className = 'skills-category-block';
            block.style = 'background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;';
            
            const uniqueId = 'cat-' + Date.now();
            block.innerHTML = `
                <div class="admin-form-group" style="display: flex; gap: 1rem; align-items: flex-end;">
                    <div style="flex: 1;">
                        <label>Category Title</label>
                        <input type="text" name="skill_category[]" class="admin-form-control skill-cat-title-input" placeholder="e.g. Databases" required>
                    </div>
                    <button type="button" class="admin-btn admin-btn-add add-skill-item-btn"><i class="fas fa-plus"></i> Add Skill Name</button>
                    <button type="button" class="admin-btn admin-btn-delete remove-cat-block-btn"><i class="fas fa-trash"></i> Delete Category</button>
                </div>
                
                <div class="skills-items-container" style="margin-top: 1rem; border-top: 1px dashed var(--border-admin); padding-top: 1rem;">
                    <h4 style="font-size: 0.9rem; color: var(--text-admin-secondary); margin-bottom: 0.8rem;">Skills inside this Category:</h4>
                </div>
            `;
            
            skillsContainer.appendChild(block);
            
            // Sync initial state of category name to items
            const catTitleInput = block.querySelector('.skill-cat-title-input');
            const itemsCont = block.querySelector('.skills-items-container');
            const addSkillBtn = block.querySelector('.add-skill-item-btn');
            
            addSkillBtn.addEventListener('click', () => {
                const categoryVal = catTitleInput.value.trim() || 'Uncategorized';
                appendSkillRow(itemsCont, categoryVal);
            });
            
            // If category title is changed, update the hidden fields of child rows
            catTitleInput.addEventListener('input', () => {
                const categoryVal = catTitleInput.value.trim() || 'Uncategorized';
                block.querySelectorAll('.skill-cat-ref').forEach(refInput => {
                    refInput.value = categoryVal;
                });
            });
        });

        // Initialize event listeners on existing categories for skill adders
        document.querySelectorAll('.skills-category-block').forEach(block => {
            const catTitleInput = block.querySelector('.skill-cat-title-input');
            const itemsCont = block.querySelector('.skills-items-container');
            const addSkillBtn = block.querySelector('.add-skill-item-btn');
            
            if (addSkillBtn && catTitleInput && itemsCont) {
                addSkillBtn.addEventListener('click', () => {
                    const categoryVal = catTitleInput.value.trim() || 'Uncategorized';
                    appendSkillRow(itemsCont, categoryVal);
                });
                
                catTitleInput.addEventListener('input', () => {
                    const categoryVal = catTitleInput.value.trim() || 'Uncategorized';
                    block.querySelectorAll('.skill-cat-ref').forEach(refInput => {
                        refInput.value = categoryVal;
                    });
                });
            }
        });
    }

    const appendSkillRow = (container, categoryName) => {
        const row = document.createElement('div');
        row.className = 'admin-grid-2 skill-item-row';
        row.style = 'background: var(--bg-admin-secondary); padding: 0.8rem; border-radius: 8px; border: 1px solid var(--border-admin); margin-bottom: 0.8rem; display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;';
        row.innerHTML = `
            <input type="hidden" name="skill_cat_ref[]" class="skill-cat-ref" value="${categoryName}">
            
            <div style="flex: 2; min-width: 150px;">
                <label style="font-size: 0.75rem;">Skill Name</label>
                <input type="text" name="skill_name[]" class="admin-form-control" placeholder="Python" required>
            </div>
            <div style="flex: 1; min-width: 100px;">
                <label style="font-size: 0.75rem;">Level (%)</label>
                <input type="number" name="skill_level[]" class="admin-form-control" value="80" min="0" max="100" required>
            </div>
            <div style="flex: 2; min-width: 150px;">
                <label style="font-size: 0.75rem;">Icon Class (FontAwesome/Devicon)</label>
                <input type="text" name="skill_icon[]" class="admin-form-control" placeholder="devicon-python-plain colored" required>
            </div>
            <button type="button" class="admin-btn admin-btn-delete remove-skill-row-btn" style="margin-top: 1.2rem; padding: 0.6rem;"><i class="fas fa-trash"></i></button>
        `;
        container.appendChild(row);
    };

    // 4. Project Modal Management
    const projectModal = document.getElementById('project-modal');
    const addProjectBtn = document.getElementById('open-add-project-modal');
    const closeProjectModal = document.getElementById('close-project-modal');
    const cancelProjectModal = document.getElementById('cancel-project-modal');
    
    const modalTitle = document.getElementById('project-modal-title');
    const projectIdInput = document.getElementById('modal-project-id');
    const projectTitleInput = document.getElementById('project_title');
    const projectCategorySelect = document.getElementById('project_category');
    const projectDateInput = document.getElementById('project_date');
    const projectDescInput = document.getElementById('project_description');
    const projectTechInput = document.getElementById('project_technologies');
    const projectDemoInput = document.getElementById('project_demo');
    const projectGithubInput = document.getElementById('project_github');

    const openModal = (title = 'Add Project') => {
        if (!projectModal) return;
        modalTitle.textContent = title;
        projectModal.classList.add('show');
    };

    const closeModal = () => {
        if (!projectModal) return;
        projectModal.classList.remove('show');
        // Reset fields
        projectIdInput.value = '';
        projectTitleInput.value = '';
        projectCategorySelect.value = 'Web Dev';
        projectDateInput.value = new Date().toISOString().split('T')[0];
        projectDescInput.value = '';
        projectTechInput.value = '';
        projectDemoInput.value = '';
        projectGithubInput.value = '';
    };

    if (addProjectBtn) {
        addProjectBtn.addEventListener('click', () => {
            openModal('Add New Project');
        });
    }

    if (closeProjectModal) closeProjectModal.addEventListener('click', closeModal);
    if (cancelProjectModal) cancelProjectModal.addEventListener('click', closeModal);
    
    // Edit Project Trigger
    document.querySelectorAll('.edit-project-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const data = btn.dataset;
            
            projectIdInput.value = data.id || '';
            projectTitleInput.value = data.title || '';
            projectCategorySelect.value = data.category || 'Web Dev';
            projectDateInput.value = data.date || new Date().toISOString().split('T')[0];
            projectDescInput.value = data.description || '';
            projectTechInput.value = data.technologies || '';
            projectDemoInput.value = data.demo || '';
            projectGithubInput.value = data.github || '';
            
            openModal('Edit Project Details');
        });
    });

    // Close modal on escape key
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && projectModal && projectModal.classList.contains('show')) {
            closeModal();
        }
    });

    // 5. Work Experience Timelines Row Adder
    const addExperienceBtn = document.getElementById('add-experience-row');
    const experienceContainer = document.getElementById('experience-rows-container');
    
    if (addExperienceBtn && experienceContainer) {
        addExperienceBtn.addEventListener('click', () => {
            // Remove warning if present
            const warning = document.getElementById('no-experience-warning');
            if (warning) warning.remove();
            
            const expCount = experienceContainer.querySelectorAll('.experience-block-item').length;
            const block = document.createElement('div');
            block.className = 'experience-block-item';
            block.style = 'background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;';
            
            block.innerHTML = `
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label>Job/Position Title</label>
                        <input type="text" name="exp_title[]" class="admin-form-control" placeholder="Data Analyst Intern" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Company/Institution</label>
                        <input type="text" name="exp_company[]" class="admin-form-control" placeholder="TechnoHacks EduTech" required>
                    </div>
                </div>
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label>Duration / Timeframe (e.g. Jun 2025 - Sep 2025)</label>
                        <input type="text" name="exp_duration[]" class="admin-form-control" placeholder="Jun 2025 - Sep 2025" required>
                    </div>
                    <div class="admin-form-group" style="display: flex; align-items: center; margin-top: 1.5rem;">
                        <input type="checkbox" name="exp_current[${expCount}]" id="current_chk_${expCount}" style="width: 20px; height: 20px; cursor: pointer;">
                        <label for="current_chk_${expCount}" style="margin-bottom: 0; margin-left: 10px; cursor: pointer;">This is my current role</label>
                    </div>
                </div>
                <div class="admin-form-group">
                    <label>Job Description Points (One point per line)</label>
                    <textarea name="exp_desc[]" class="admin-form-control" rows="4" placeholder="Analyzed dataset trends...&#10;Built ML predictive dashboards..." required></textarea>
                </div>
                <button type="button" class="admin-btn admin-btn-delete remove-experience-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i> Remove Block</button>
            `;
            experienceContainer.appendChild(block);
        });
    }

    // 6. Education Row Adder
    const addEduBtn = document.getElementById('add-education-row');
    const eduContainer = document.getElementById('education-rows-container');
    if (addEduBtn && eduContainer) {
        addEduBtn.addEventListener('click', () => {
            const block = document.createElement('div');
            block.className = 'education-block-item';
            block.style = 'background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;';
            block.innerHTML = `
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label>Degree / Qualification</label>
                        <input type="text" name="edu_degree[]" class="admin-form-control" placeholder="Bachelor of Engineering" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Institution / University Name</label>
                        <input type="text" name="edu_inst[]" class="admin-form-control" placeholder="Pune University" required>
                    </div>
                </div>
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label>Duration Timeframe (e.g. 2022 - 2026)</label>
                        <input type="text" name="edu_duration[]" class="admin-form-control" placeholder="2022 - 2026" required>
                    </div>
                    <div class="admin-form-group">
                        <label>GPA / Grade status</label>
                        <input type="text" name="edu_grade[]" class="admin-form-control" placeholder="CGPA: 9.0" required>
                    </div>
                </div>
                <button type="button" class="admin-btn admin-btn-delete remove-edu-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i></button>
            `;
            eduContainer.appendChild(block);
        });
    }

    // 7. Certification Row Adder
    const addCertBtn = document.getElementById('add-certification-row');
    const certContainer = document.getElementById('certification-rows-container');
    if (addCertBtn && certContainer) {
        addCertBtn.addEventListener('click', () => {
            const block = document.createElement('div');
            block.className = 'cert-block-item';
            block.style = 'background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;';
            block.innerHTML = `
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label>Certification Name</label>
                        <input type="text" name="cert_name[]" class="admin-form-control" placeholder="Deep Learning Specialization" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Issuer / Provider</label>
                        <input type="text" name="cert_issuer[]" class="admin-form-control" placeholder="Coursera / DeepLearning.AI" required>
                    </div>
                </div>
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label>Date Issued</label>
                        <input type="text" name="cert_date[]" class="admin-form-control" placeholder="Jan 2026" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Verification URL</label>
                        <input type="text" name="cert_url[]" class="admin-form-control" placeholder="https://coursera.org/verify/123">
                    </div>
                </div>
                <button type="button" class="admin-btn admin-btn-delete remove-cert-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i></button>
            `;
            certContainer.appendChild(block);
        });
    }

    // 8. Service Row Adder
    const addServiceBtn = document.getElementById('add-service-row');
    const serviceContainer = document.getElementById('services-rows-container');
    if (addServiceBtn && serviceContainer) {
        addServiceBtn.addEventListener('click', () => {
            const block = document.createElement('div');
            block.className = 'service-block-item';
            block.style = 'background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;';
            block.innerHTML = `
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label>Service Title</label>
                        <input type="text" name="service_titles[]" class="admin-form-control" placeholder="AI Core Integrations" required>
                    </div>
                    <div class="admin-form-group">
                        <label>FontAwesome Icon Class (e.g. fas fa-brain)</label>
                        <input type="text" name="service_icons[]" class="admin-form-control" placeholder="fas fa-brain" required>
                    </div>
                </div>
                <div class="admin-form-group">
                    <label>Description Details</label>
                    <textarea name="service_descriptions[]" class="admin-form-control" rows="3" placeholder="Writing smart prompt templates and middleware configurations..." required></textarea>
                </div>
                <button type="button" class="admin-btn admin-btn-delete remove-service-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i></button>
            `;
            serviceContainer.appendChild(block);
        });
    }

    // 9. Testimonial Row Adder
    const addTestimonialBtn = document.getElementById('add-testimonial-row');
    const testimonialsContainer = document.getElementById('testimonials-rows-container');
    if (addTestimonialBtn && testimonialsContainer) {
        addTestimonialBtn.addEventListener('click', () => {
            const block = document.createElement('div');
            block.className = 'testimonial-block-item';
            block.style = 'background: var(--bg-admin-primary); border: 1px solid var(--border-admin); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; position: relative;';
            block.innerHTML = `
                <div class="admin-grid-2">
                    <div class="admin-form-group">
                        <label>Client Name</label>
                        <input type="text" name="client_name[]" class="admin-form-control" placeholder="John Doe" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Position / Company Details (e.g. CEO, Innovate Labs)</label>
                        <input type="text" name="client_role[]" class="admin-form-control" placeholder="Product Manager" required>
                    </div>
                </div>
                <div class="admin-form-group">
                    <label>Avatar image URL (Optional)</label>
                    <input type="text" name="client_avatar[]" class="admin-form-control" placeholder="https://images.unsplash.com/photo-123">
                </div>
                <div class="admin-form-group">
                    <label>Recommendation text</label>
                    <textarea name="client_text[]" class="admin-form-control" rows="4" placeholder="Sarthak is an outstanding developer..." required></textarea>
                </div>
                <button type="button" class="admin-btn admin-btn-delete remove-testimonial-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;"><i class="fas fa-trash"></i></button>
            `;
            testimonialsContainer.appendChild(block);
        });
    }
});
