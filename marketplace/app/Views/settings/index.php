<?php
$title = 'Settings';
require_once __DIR__ . '/../layouts/header.php';

// Display success/error messages
if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> 
        <?php echo htmlspecialchars($_SESSION['success_message']); ?>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> 
        <?php echo htmlspecialchars($_SESSION['error_message']); ?>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<div class="content">
    <div class="page-header">
        <h1><i class="fas fa-cog"></i> Settings</h1>
        <p>Manage your account and preferences</p>
    </div>
    
    <div class="content-grid">
        <!-- Profile Settings -->
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-user-edit"></i> Profile Settings</h3>
            </div>
            <div class="card-body">
                <form class="settings-form">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="fullName" 
                               value="<?php echo htmlspecialchars($user['full_name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" 
                               value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                        <small class="form-help">Username cannot be changed</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Security Settings -->
        <div class="content-card">
            <div class="card-header">
                <h3><i class="fas fa-shield-alt"></i> Security</h3>
            </div>
            <div class="card-body">
                <form class="settings-form">
                    <div class="form-group">
                        <label for="currentPassword">Current Password</label>
                        <input type="password" id="currentPassword" name="currentPassword">
                    </div>
                    
                    <div class="form-group">
                        <label for="newPassword">New Password</label>
                        <input type="password" id="newPassword" name="newPassword">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirm New Password</label>
                        <input type="password" id="confirmPassword" name="confirmPassword">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                </form>
                
                <div class="security-options" style="margin-top: 30px;">
                    <h4><i class="fas fa-bell"></i> Notification Settings</h4>
                    <div class="checkbox-group">
                        <label>
                            <input type="checkbox" name="email_notifications" value="1" 
                                <?php echo (isset($user['email_notifications']) && $user['email_notifications']) ? 'checked' : ''; ?>> 
                            Email notifications
                        </label>
                        <label>
                            <input type="checkbox" name="order_updates" value="1"
                                <?php echo (isset($user['order_updates']) && $user['order_updates']) ? 'checked' : ''; ?>> 
                            Order updates
                        </label>
                        <label>
                            <input type="checkbox" name="marketing_emails" value="1"
                                <?php echo (isset($user['marketing_emails']) && $user['marketing_emails']) ? 'checked' : ''; ?>> 
                            Marketing emails
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Danger Zone -->
    <div class="content-card" style="border: 2px solid #fee2e2;">
        <div class="card-header" style="border-bottom-color: #fee2e2;">
            <h3 style="color: #dc2626;"><i class="fas fa-exclamation-triangle"></i> Danger Zone</h3>
        </div>
        <div class="card-body">
            <div class="danger-actions">
                <div class="danger-action">
                    <h4>Delete Account</h4>
                    <p>Permanently delete your account and all associated data.</p>
                    <button class="btn btn-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash"></i> Delete Account
                    </button>
                </div>
                
                <div class="danger-action">
                    <h4>Deactivate Account</h4>
                    <p>Temporarily deactivate your account. You can reactivate later.</p>
                    <button class="btn btn-outline" style="border-color: #dc2626; color: #dc2626;">
                        <i class="fas fa-user-slash"></i> Deactivate Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<style>
    .settings-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .form-group label {
        font-weight: 500;
        color: #374151;
    }
    
    .form-group input {
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 1rem;
    }
    
    .form-group input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-help {
        font-size: 0.85rem;
        color: #6b7280;
    }
    
    .checkbox-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 15px;
    }
    
    .checkbox-group label {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }
    
    .danger-actions {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }
    
    .danger-action {
        padding: 20px;
        background: #fef2f2;
        border-radius: 8px;
    }
    
    .danger-action h4 {
        color: #dc2626;
        margin-bottom: 5px;
    }
    
    .danger-action p {
        color: #6b7280;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    
    .btn-danger {
        background: #dc2626;
        color: white;
        border: none;
    }
    
    .btn-danger:hover {
        background: #b91c1c;
    }
</style>

<script>
function confirmDelete() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
        alert('Account deletion requested. This feature is not yet implemented.');
    }
}
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>