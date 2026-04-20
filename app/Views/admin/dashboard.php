<?php
$data['title'] = 'Admin Dashboard';
$data['page_title'] = 'Dashboard';
$data['current_page'] = 'dashboard';

$content = '
<div class="welcome-message">
    <h3>Welcome to Admin Dashboard!</h3>
    <p>Your comprehensive administration control panel for managing the application.</p>
</div>

<h2>Quick Overview</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div style="background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #e0e0e0; border-left: 4px solid #0066cc;">
        <h4 style="color: #1a3b5d; margin-bottom: 0.5rem; font-size: 1.1rem;">System Status</h4>
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <div style="width: 12px; height: 12px; background: #28a745; border-radius: 50%;"></div>
            <span style="color: #28a745; font-weight: 600;">All Systems Operational</span>
        </div>
        <p style="color: #666; font-size: 0.9rem;">All services are running normally</p>
    </div>
    
    <div style="background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #e0e0e0; border-left: 4px solid #ffc107;">
        <h4 style="color: #1a3b5d; margin-bottom: 0.5rem; font-size: 1.1rem;">Recent Activity</h4>
        <div style="margin-bottom: 1rem;">
            <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;"><strong>Last Login:</strong> Today at 2:30 PM</p>
            <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;"><strong>Last Backup:</strong> Yesterday at 11:00 PM</p>
            <p style="color: #666; font-size: 0.9rem;"><strong>Last Update:</strong> 3 days ago</p>
        </div>
    </div>
    
    <div style="background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #e0e0e0; border-left: 4px solid #17a2b8;">
        <h4 style="color: #1a3b5d; margin-bottom: 0.5rem; font-size: 1.1rem;">Quick Stats</h4>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div>
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.25rem;">Total Users</p>
                <p style="color: #1a3b5d; font-size: 1.5rem; font-weight: 700;">0</p>
            </div>
            <div>
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.25rem;">Total Posts</p>
                <p style="color: #1a3b5d; font-size: 1.5rem; font-weight: 700;">0</p>
            </div>
        </div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Users</h3>
        <div class="number">0</div>
    </div>
    <div class="stat-card">
        <h3>Total Posts</h3>
        <div class="number">0</div>
    </div>
    <div class="stat-card">
        <h3>Total Pages</h3>
        <div class="number">0</div>
    </div>
    <div class="stat-card">
        <h3>System Status</h3>
        <div class="number">Online</div>
    </div>
</div>

<h2>Quick Actions</h2>
<div class="quick-actions">
    <div class="quick-action-card">
        <h4>Manage Users</h4>
        <p>Add, edit, or remove user accounts</p>
    </div>
    <div class="quick-action-card">
        <h4>Content Management</h4>
        <p>Manage posts, pages, and media</p>
    </div>
    <div class="quick-action-card">
        <h4>System Settings</h4>
        <p>Configure application settings</p>
    </div>
    <div class="quick-action-card">
        <h4>View Logs</h4>
        <p>Monitor system activity and errors</p>
    </div>
</div>

<h2>Recent Notifications</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0;">
    <div style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #f0f0f0;">
        <div style="display: flex; align-items: flex-start; gap: 1rem;">
            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #28a745, #20c997); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; flex-shrink: 0;">✓</div>
            <div>
                <h4 style="color: #1a3b5d; margin-bottom: 0.25rem; font-size: 1rem;">System Update Completed</h4>
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.25rem;">Successfully updated to version 1.0.0</p>
                <p style="color: #999; font-size: 0.8rem;">2 hours ago</p>
            </div>
        </div>
    </div>
    
    <div style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #f0f0f0;">
        <div style="display: flex; align-items: flex-start; gap: 1rem;">
            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #ffc107, #e0a800); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; flex-shrink: 0;">!</div>
            <div>
                <h4 style="color: #1a3b5d; margin-bottom: 0.25rem; font-size: 1rem;">Backup Reminder</h4>
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.25rem;">Scheduled backup in 2 days</p>
                <p style="color: #999; font-size: 0.8rem;">Yesterday</p>
            </div>
        </div>
    </div>
    
    <div>
        <div style="display: flex; align-items: flex-start; gap: 1rem;">
            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #17a2b8, #138496); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; flex-shrink: 0;">ℹ️</div>
            <div>
                <h4 style="color: #1a3b5d; margin-bottom: 0.25rem; font-size: 1rem;">New User Registration</h4>
                <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.25rem;">User john_doe registered successfully</p>
                <p style="color: #999; font-size: 0.8rem;">3 days ago</p>
            </div>
        </div>
    </div>
</div>
';

$data['content'] = $content;

echo view('admin/layout', $data);
?>
