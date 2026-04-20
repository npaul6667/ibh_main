<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .header {
            background: linear-gradient(135deg, #1a3b5d 0%, #2c5282 100%);
            color: white;
            padding: 1rem 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-bottom: 3px solid #0066cc;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 4px;
            transition: background 0.2s;
        }
        
        .menu-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .btn {
            padding: 0.5rem 1rem;
            background: white;
            color: #1a3b5d;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .btn:hover {
            background: #f0f4f8;
        }
        
        .container {
            max-width: 100px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 2rem;
        }
        
        .sidebar {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            height: fit-content;
            position: sticky;
            top: 2rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(0,102,204,0.1);
        }
        
        .sidebar.collapsed {
            transform: translateX(-100%);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1001;
            border-radius: 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.3);
        }
        
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }
        
        .overlay.active {
            display: block;
        }
        
        .header {
            position: relative;
            z-index: 998;
        }
        
        .sidebar h3 {
            color: #1a3b5d;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #0066cc;
        }
        
        .nav-section {
            margin-bottom: 2rem;
        }
        
        .nav-section-title {
            color: #666;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.75rem;
            padding-left: 0.5rem;
        }
        
        .nav-menu {
            list-style: none;
        }
        
        .nav-menu li {
            margin-bottom: 0.25rem;
        }
        
        .nav-menu a {
            display: flex;
            align-items: center;
            padding: 0.875rem 1rem;
            color: #444;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
        }
        
        .nav-menu a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0,102,204,0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .nav-menu a:hover {
            background: linear-gradient(135deg, #f0f4f8 0%, #e8f0fe 100%);
            color: #0066cc;
            transform: translateX(3px);
        }
        
        .nav-menu a:hover::before {
            left: 100%;
        }
        
        .nav-menu a.active {
            background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0,102,204,0.3);
        }
                
        .nav-badge {
            margin-left: auto;
            background: #dc3545;
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .action-buttons {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(0,102,204,0.1);
        }
        
        .action-btn {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,102,204,0.3);
        }
        
        .action-btn.secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        }
        
        .action-btn.secondary:hover {
            box-shadow: 0 4px 15px rgba(108,117,125,0.3);
        }
        
        .action-btn.danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }
        
        .action-btn.danger:hover {
            box-shadow: 0 4px 15px rgba(220,53,69,0.3);
        }
        
        .content {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,102,204,0.1);
        }
        
        .content h2 {
            color: #1a3b5d;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            font-weight: 600;
            border-bottom: 2px solid #0066cc;
            padding-bottom: 0.5rem;
            position: relative;
        }
        
        .content h2::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 50px;
            height: 2px;
            background: #0066cc;
        }
        
        .footer {
            background: #1a3b5d;
            color: white;
            padding: 2rem;
            margin-top: 3rem;
            border-top: 3px solid #0066cc;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }
        
        .footer p {
            margin-bottom: 0.5rem;
            opacity: 0.8;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 1rem;
        }
        
        .footer-links a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.2s;
        }
        
        .footer-links a:hover {
            opacity: 1;
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
                z-index: 1002;
            }
            
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                z-index: 1001;
                border-radius: 0;
                transform: translateX(-100%);
                box-shadow: 2px 0 10px rgba(0,0,0,0.3);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .content {
                order: 1;
                position: relative;
                z-index: 1;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <button class="menu-toggle" onclick="toggleSidebar()">menu</button>
            <h1><?= esc($page_title ?? 'Admin Panel') ?></h1>
            <div class="header-actions">
                <span>Welcome, <?= session()->get('admin_username') ? esc(session()->get('admin_username')) : 'Admin' ?></span>
                <a href="<?= site_url('/admin/logout') ?>" class="btn">Logout</a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="overlay" onclick="toggleSidebar()"></div>
        <div class="main-content">
            <aside class="sidebar">
                <h3>Admin Panel</h3>
                
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <ul class="nav-menu">
                        <li><a href="<?= site_url('/admin') ?>" class="<?= $current_page === 'dashboard' ? 'active' : '' ?>">
                            <span>Dashboard</span>
                        </a></li>

                         <li><a href="<?= site_url('/admin/home') ?>" class="<?= $current_page === 'home' ? 'active' : '' ?>">
                            <span>Home</span>
                        </a></li>

                         <li><a href="<?= site_url('/admin/about') ?>" class="<?= $current_page === 'about' ? 'active' : '' ?>">
                            <span>About</span>
                        </a></li>

                        
                    </ul>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Management</div>
                    <ul class="nav-menu">
                        <li><a href="<?= site_url('/admin/users') ?>" class="<?= $current_page === 'users' ? 'active' : '' ?>">
                            <span>Users</span>
                            <span class="nav-badge">0</span>
                        </a></li>
                        <li><a href="<?= site_url('/admin/content') ?>" class="<?= $current_page === 'content' ? 'active' : '' ?>">
                            <span>Content</span>
                        </a></li>
                        <li><a href="<?= site_url('/admin/media') ?>" class="<?= $current_page === 'media' ? 'active' : '' ?>">
                            <span>Media</span>
                        </a></li>
                    </ul>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <ul class="nav-menu">
                        <li><a href="<?= site_url('/admin/settings') ?>" class="<?= $current_page === 'settings' ? 'active' : '' ?>">
                            <span>Settings</span>
                        </a></li>
                        <li><a href="<?= site_url('/admin/logs') ?>" class="<?= $current_page === 'logs' ? 'active' : '' ?>">
                            <span>Logs</span>
                        </a></li>
                        <li><a href="<?= site_url('/admin/backup') ?>" class="<?= $current_page === 'backup' ? 'active' : '' ?>">
                            <span>Backup</span>
                        </a></li>
                    </ul>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
                    <ul class="nav-menu">
                        <li><a href="<?= site_url('/admin/profile') ?>" class="<?= $current_page === 'profile' ? 'active' : '' ?>">
                            <span>Profile</span>
                        </a></li>
                        <li><a href="<?= site_url('/admin/logout') ?>">
                            <span>Logout</span>
                        </a></li>
                    </ul>
                </div>
                
                <div class="action-buttons">
                    <a href="<?= site_url('/admin/settings') ?>" class="action-btn">
                        <span>Settings</span>
                    </a>
                    <a href="<?= site_url('/admin/backup') ?>" class="action-btn secondary">
                        <span>Backup</span>
                    </a>
                    <a href="<?= site_url('/admin/logout') ?>" class="action-btn danger">
                        <span>Logout</span>
                    </a>
                </div>
            </aside>
            
            <main class="content">
                <?= $content ?>
            </main>
        </div>
    </div>
    
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; <?= date('Y') ?> Admin Panel. All rights reserved.</p>
            <div class="footer-links">
                <a href="<?= site_url('/admin/settings') ?>">Settings</a>
                <a href="<?= site_url('/admin/help') ?>">Help</a>
                <a href="<?= site_url('/admin/about') ?>">About</a>
            </div>
        </div>
    </footer>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.overlay');
            
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        
        // Close sidebar when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.overlay');
            const menuToggle = document.querySelector('.menu-toggle');
            
            if (!sidebar.contains(event.target) && !menuToggle.contains(event.target) && sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });
    </script>
</body>
</html>
