<?php
echo view('admin/header', $data);
?>

<div class="welcome-message">
    <h3><?= esc($page_title) ?></h3>
    <p><?= esc($page_content) ?></p>
</div>

<h2><?= esc($page_title) ?> Management</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <?php if ($current_page === 'help'): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <div style="padding: 1.5rem; border-left: 3px solid #0066cc; background: #f8f9fa;">
                <h4 style="color: #1a3b5d; margin-bottom: 0.5rem;">Getting Started</h4>
                <p style="color: #666; font-size: 0.9rem;">Learn the basics of admin panel navigation and features.</p>
            </div>
            
            <div style="padding: 1.5rem; border-left: 3px solid #28a745; background: #f8f9fa;">
                <h4 style="color: #1a3b5d; margin-bottom: 0.5rem;">Documentation</h4>
                <p style="color: #666; font-size: 0.9rem;">Access comprehensive documentation for all features.</p>
            </div>
            
            <div style="padding: 1.5rem; border-left: 3px solid #ffc107; background: #f8f9fa;">
                <h4 style="color: #1a3b5d; margin-bottom: 0.5rem;">FAQ</h4>
                <p style="color: #666; font-size: 0.9rem;">Find answers to common questions and issues.</p>
            </div>
        </div>
        
        <h3 style="color: #1a3b5d; margin: 2rem 0 1rem 0;">Quick Links</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <a href="<?= site_url('/admin/dashboard') ?>" style="display: block; padding: 1rem; background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 4px; text-decoration: none; color: #1a3b5d; text-align: center; transition: all 0.2s;" onmouseover="this.style.background='#e9ecef'; this.style.borderColor='#adb5bd'" onmouseout="this.style.background='#f8f9fa'; this.style.borderColor='#e0e0e0'">
                <strong>Dashboard</strong>
            </a>
            <a href="<?= site_url('/admin/settings') ?>" style="display: block; padding: 1rem; background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 4px; text-decoration: none; color: #1a3b5d; text-align: center; transition: all 0.2s;" onmouseover="this.style.background='#e9ecef'; this.style.borderColor='#adb5bd'" onmouseout="this.style.background='#f8f9fa'; this.style.borderColor='#e0e0e0'">
                <strong>Settings</strong>
            </a>
            <a href="<?= site_url('/admin/about') ?>" style="display: block; padding: 1rem; background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 4px; text-decoration: none; color: #1a3b5d; text-align: center; transition: all 0.2s;" onmouseover="this.style.background='#e9ecef'; this.style.borderColor='#adb5bd'" onmouseout="this.style.background='#f8f9fa'; this.style.borderColor='#e0e0e0'">
                <strong>About</strong>
            </a>
        </div>
    
    <?php elseif ($current_page === 'profile'): ?>
        <form style="max-width: 600px;">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Username</label>
                <input type="text" value="<?= session()->get('admin_username') ?>" readonly style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem; background: #f8f9fa;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Email</label>
                <input type="email" value="admin@example.com" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Full Name</label>
                <input type="text" value="Administrator" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Bio</label>
                <textarea rows="4" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem; resize: vertical;">System administrator with full access to all features.</textarea>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer;">
                    Update Profile
                </button>
                <button type="button" style="background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer;">
                    Cancel
                </button>
            </div>
        </form>
    
    <?php elseif ($current_page === 'logs'): ?>
        <div style="margin-bottom: 2rem;">
            <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                <button style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; font-weight: 500; cursor: pointer;">
                    All Logs
                </button>
                <button style="background: #f8f9fa; color: #333; border: 1px solid #ddd; padding: 0.5rem 1rem; border-radius: 4px; font-weight: 500; cursor: pointer;">
                    Error Logs
                </button>
                <button style="background: #f8f9fa; color: #333; border: 1px solid #ddd; padding: 0.5rem 1rem; border-radius: 4px; font-weight: 500; cursor: pointer;">
                    Access Logs
                </button>
            </div>
        </div>
        
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #e0e0e0; font-weight: 600;">Timestamp</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #e0e0e0; font-weight: 600;">Level</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #e0e0e0; font-weight: 600;">Message</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #e0e0e0; font-weight: 600;">User</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0; color: #666;">2024-04-13 14:30:00</td>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0;"><span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">INFO</span></td>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0; color: #666;">User logged in successfully</td>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0; color: #666;">admin</td>
                    </tr>
                    <tr>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0; color: #666;">2024-04-13 14:25:00</td>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0;"><span style="background: #ffc107; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">WARNING</span></td>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0; color: #666;">Database connection timeout</td>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0; color: #666;">system</td>
                    </tr>
                </tbody>
            </table>
        </div>
    
    <?php elseif ($current_page === 'backup'): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div style="background: white; padding: 1.5rem; border: 1px solid #e0e0e0; border-radius: 8px;">
                <h4 style="color: #1a3b5d; margin-bottom: 1rem;">Quick Backup</h4>
                <button onclick="startBackup()" style="width: 100%; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border: none; padding: 1rem; border-radius: 8px; font-weight: 500; cursor: pointer; margin-bottom: 1rem;">
                    Start Full Backup
                </button>
                <p style="color: #666; font-size: 0.9rem;">Create complete backup of database and files</p>
            </div>
            
            <div style="background: white; padding: 1.5rem; border: 1px solid #e0e0e0; border-radius: 8px;">
                <h4 style="color: #1a3b5d; margin-bottom: 1rem;">Backup Settings</h4>
                <div style="margin-bottom: 1rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: #333;">
                        <input type="checkbox" checked>
                        <span>Auto Backup</span>
                    </label>
                    <p style="color: #666; font-size: 0.9rem; margin-top: 0.5rem;">Enable automatic daily backups</p>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Backup Time</label>
                    <input type="time" value="02:00" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
                </div>
            </div>
        </div>
        
        <h3 style="color: #1a3b5d; margin-bottom: 1rem;">Recent Backups</h3>
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #e0e0e0; font-weight: 600;">Date</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #e0e0e0; font-weight: 600;">Type</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #e0e0e0; font-weight: 600;">Size</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #e0e0e0; font-weight: 600;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0; color: #666;">2024-04-12 02:00:00</td>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0; color: #666;">Full Backup</td>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0; color: #666;">12.5 MB</td>
                        <td style="padding: 1rem; border-bottom: 1px solid #f0f0f0;">
                            <button style="background: #0066cc; color: white; border: none; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.8rem; cursor: pointer;">Download</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    
    <?php elseif ($current_page === 'media'): ?>
        <div style="margin-bottom: 2rem;">
            <button style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer;">
                Upload Files
            </button>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
            <div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 1rem; text-align: center;">
                <div style="width: 60px; height: 60px; background: #f8f9fa; border-radius: 8px; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: #666; font-size: 1.5rem;">📄</div>
                <h4 style="color: #1a3b5d; margin-bottom: 0.5rem; font-size: 0.9rem;">document.pdf</h4>
                <p style="color: #666; font-size: 0.8rem;">2.5 MB</p>
            </div>
            
            <div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 1rem; text-align: center;">
                <div style="width: 60px; height: 60px; background: #f8f9fa; border-radius: 8px; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: #666; font-size: 1.5rem;">🖼️</div>
                <h4 style="color: #1a3b5d; margin-bottom: 0.5rem; font-size: 0.9rem;">image.jpg</h4>
                <p style="color: #666; font-size: 0.8rem;">1.2 MB</p>
            </div>
        </div>
    
    <?php elseif ($current_page === 'content'): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div style="background: white; padding: 1.5rem; border: 1px solid #e0e0e0; border-radius: 8px;">
                <h4 style="color: #1a3b5d; margin-bottom: 1rem;">Posts</h4>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span style="color: #666; font-size: 0.9rem;">Total Posts</span>
                    <span style="color: #1a3b5d; font-size: 1.5rem; font-weight: 700;">0</span>
                </div>
                <button style="width: 100%; background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem; border-radius: 8px; font-weight: 500; cursor: pointer;">
                    Manage Posts
                </button>
            </div>
            
            <div style="background: white; padding: 1.5rem; border: 1px solid #e0e0e0; border-radius: 8px;">
                <h4 style="color: #1a3b5d; margin-bottom: 1rem;">Pages</h4>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span style="color: #666; font-size: 0.9rem;">Total Pages</span>
                    <span style="color: #1a3b5d; font-size: 1.5rem; font-weight: 700;">0</span>
                </div>
                <button style="width: 100%; background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem; border-radius: 8px; font-weight: 500; cursor: pointer;">
                    Manage Pages
                </button>
            </div>
        </div>
        
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 8px;">
            <h3 style="color: #1a3b5d; padding: 1.5rem 1.5rem 1rem 1.5rem; border-bottom: 1px solid #e0e0e0;">Recent Content</h3>
            <div style="padding: 1.5rem; text-align: center; color: #666;">
                <p style="margin-bottom: 1rem;">No content created yet.</p>
                <button style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500; cursor: pointer;">
                    Create First Post
                </button>
            </div>
        </div>
    
    <?php else: ?>
        <div style="text-align: center; padding: 3rem; color: #666;">
            <h3 style="margin-bottom: 1rem;">Page Under Development</h3>
            <p>This page is currently being developed and will be available soon.</p>
        </div>
    <?php endif; ?>
</div>

<script>
function startBackup() {
    if (confirm('Are you sure you want to start a full backup? This may take a few minutes.')) {
        alert('Backup started! You will be notified when complete.');
    }
}
</script>

<?php
echo view('admin/footer');
?>
