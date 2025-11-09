<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'HockeyTapes - NHL Game Library'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --transition-speed: 0.3s;
        }
        
        body {
            transition: background-color var(--transition-speed), color var(--transition-speed);
        }
        
        .game-card {
            transition: transform 0.2s, box-shadow var(--transition-speed), background-color var(--transition-speed), border-color var(--transition-speed);
        }
        .game-card:hover {
            transform: translateY(-2px);
        }
        
        [data-bs-theme="light"] .game-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        [data-bs-theme="dark"] .game-card:hover {
            box-shadow: 0 4px 8px rgba(255,255,255,0.1);
        }
        
        .team-badge {
            font-size: 0.9em;
        }
        
        .theme-toggle {
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .theme-toggle:hover {
            transform: scale(1.1);
        }
        
        /* Smooth transitions for navbar and footer */
        .navbar, .footer {
            transition: background-color var(--transition-speed), color var(--transition-speed);
        }
        
        /* Ensure cards have proper contrast in dark mode */
        [data-bs-theme="dark"] .card {
            border-color: rgba(255, 255, 255, 0.125);
        }
        
        /* Fix table styling in dark mode */
        [data-bs-theme="dark"] .table-light,
        [data-bs-theme="dark"] thead {
            background-color: rgba(255, 255, 255, 0.15) !important;
            color: var(--bs-body-color) !important;
        }
        
        [data-bs-theme="dark"] thead th,
        [data-bs-theme="dark"] .table thead th,
        [data-bs-theme="dark"] .table-light th {
            background-color: rgba(255, 255, 255, 0.15) !important;
            color: var(--bs-body-color) !important;
            border-bottom-color: rgba(255, 255, 255, 0.25) !important;
            border-bottom-width: 2px !important;
            font-weight: 600 !important;
        }
        
        /* Fix dropdown styling */
        [data-bs-theme="dark"] #team-dropdown {
            background-color: var(--bs-dark) !important;
            border-color: rgba(255, 255, 255, 0.125) !important;
        }
        
        [data-bs-theme="dark"] .team-dropdown-item:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
        }
        
        /* Ensure form controls work well in dark mode */
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: var(--bs-dark);
            border-color: rgba(255, 255, 255, 0.125);
            color: var(--bs-body-color);
        }
        
        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            background-color: var(--bs-dark);
            border-color: var(--bs-primary);
            color: var(--bs-body-color);
        }
        
        /* Ensure warning badges are readable in dark mode */
        [data-bs-theme="dark"] .bg-warning.text-dark {
            color: #000 !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                <i class="bi bi-hockey-stick"></i> HockeyTapes
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('games.index')); ?>">Games</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('recordings.index')); ?>">Recordings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('settings.index')); ?>">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <button class="btn btn-link nav-link theme-toggle" id="themeToggle" aria-label="Toggle theme">
                            <i class="bi bi-sun-fill" id="themeIcon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="footer bg-body-secondary mt-5 py-4">
        <div class="container text-center">
            <p class="text-muted mb-0">&copy; <?php echo e(date('Y')); ?> HockeyTapes - NHL Game Library Manager</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            // Wait for DOM to be ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initTheme);
            } else {
                initTheme();
            }
            
            function initTheme() {
                // Get theme from localStorage or default to light
                const savedTheme = localStorage.getItem('theme') || 'light';
                const html = document.documentElement;
                
                // Get theme toggle elements
                const themeToggle = document.getElementById('themeToggle');
                const themeIcon = document.getElementById('themeIcon');
                
                // Apply saved theme
                html.setAttribute('data-bs-theme', savedTheme);
                
                function updateThemeIcon(theme) {
                    if (themeIcon) {
                        if (theme === 'dark') {
                            themeIcon.className = 'bi bi-moon-fill';
                        } else {
                            themeIcon.className = 'bi bi-sun-fill';
                        }
                    }
                }
                
                // Update icon based on saved theme
                updateThemeIcon(savedTheme);
                
                function toggleTheme() {
                    const currentTheme = html.getAttribute('data-bs-theme');
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    
                    html.setAttribute('data-bs-theme', newTheme);
                    localStorage.setItem('theme', newTheme);
                    updateThemeIcon(newTheme);
                }
                
                if (themeToggle) {
                    themeToggle.addEventListener('click', toggleTheme);
                }
                
                // Update navbar background based on theme
                function updateNavbar() {
                    const navbar = document.querySelector('.navbar');
                    if (navbar) {
                        const currentTheme = html.getAttribute('data-bs-theme');
                        if (currentTheme === 'dark') {
                            navbar.className = 'navbar navbar-expand-lg navbar-dark bg-dark';
                        } else {
                            navbar.className = 'navbar navbar-expand-lg navbar-dark bg-primary';
                        }
                    }
                }
                
                // Watch for theme changes and update navbar
                const observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.type === 'attributes' && mutation.attributeName === 'data-bs-theme') {
                            updateNavbar();
                        }
                    });
                });
                
                observer.observe(html, {
                    attributes: true,
                    attributeFilter: ['data-bs-theme']
                });
                
                // Initial navbar update
                updateNavbar();
            }
        })();
    </script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>

<?php /**PATH /var/www/html/resources/views/layouts/app.blade.php ENDPATH**/ ?>