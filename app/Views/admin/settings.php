<?php
$data['title'] = 'System Settings';
$data['page_title'] = 'Settings';
$data['current_page'] = 'settings';

echo view('admin/header', $data);

?>
<div class="welcome-message">
    <h3>System Settings</h3>
    <p>Configure application settings and preferences.</p>
</div>

<h2>General Settings</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 2rem;">
    <form>
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Site Name</label>
            <input type="text" value="Admin Panel" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Site Email</label>
            <input type="email" value="admin@example.com" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Timezone</label>
            <select style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
                <option>UTC</option>
                <option>America/New_York</option>
                <option>Europe/London</option>
                <option>Asia/Tokyo</option>
            </select>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" checked style="width: 18px; height: 18px;">
                <span style="font-weight: 600; color: #333;">Enable Maintenance Mode</span>
            </label>
        </div>
        
        <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500;">
            Save Settings
        </button>
    </form>
</div>

<h2>Security Settings</h2>
<div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid #e0e0e0;">
    <form>
        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" checked style="width: 18px; height: 18px;">
                <span style="font-weight: 600; color: #333;">Enable Two-Factor Authentication</span>
            </label>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" checked style="width: 18px; height: 18px;">
                <span style="font-weight: 600; color: #333;">Force HTTPS</span>
            </label>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Session Timeout (minutes)</label>
            <input type="number" value="120" style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem;">
        </div>
        
        <button type="submit" style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500;">
            Update Security Settings
        </button>
    </form>
</div>

<?php
echo view('admin/footer');
?>

$data['content'] = $content;

echo view('admin/layout', $data);
?>
