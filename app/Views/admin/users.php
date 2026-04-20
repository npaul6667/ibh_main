<?php
$data['title'] = 'Users Management';
$data['page_title'] = 'Users';
$data['current_page'] = 'users';

$content = '
<div class="welcome-message">
    <h3>Users Management</h3>
    <p>Manage user accounts, permissions, and access levels.</p>
</div>

<h2>All Users</h2>
<div style="background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #e0e0e0;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #0066cc;">ID</th>
                <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #0066cc;">Username</th>
                <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #0066cc;">Email</th>
                <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #0066cc;">Status</th>
                <th style="padding: 1rem; text-align: left; border-bottom: 2px solid #0066cc;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr style="border-bottom: 1px solid #e0e0e0;">
                <td style="padding: 1rem;">1</td>
                <td style="padding: 1rem;">admin</td>
                <td style="padding: 1rem;">admin@example.com</td>
                <td style="padding: 1rem;"><span style="background: #28a745; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Active</span></td>
                <td style="padding: 1rem;">
                    <button style="background: #007bff; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; margin-right: 0.5rem;">Edit</button>
                    <button style="background: #dc3545; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px;">Delete</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div style="margin-top: 2rem;">
    <button style="background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 500;">
        Add New User
    </button>
</div>
';

$data['content'] = $content;

echo view('admin/layout', $data);
?>
