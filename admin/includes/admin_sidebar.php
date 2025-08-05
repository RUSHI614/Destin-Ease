<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="admin-sidebar">
    <div class="sidebar-header">
        <h2>Destin-ease</h2>
        <p>Admin Panel</p>
    </div>
    
    <nav>
        <ul class="admin-nav">
            <li>
                <a href="dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="users.php" class="<?php echo $current_page === 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> User Management
                </a>
            </li>
            <li>
                <a href="bookings.php" class="<?php echo $current_page === 'bookings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check"></i> Bookings
                </a>
            </li>
            <li>
                <a href="packing_list.php" class="<?php echo $current_page === 'packing_list.php' ? 'active' : ''; ?>">
                    <i class="fas fa-suitcase"></i> Packing List
                </a>
            </li>
            <li>
                <a href="packages.php" class="<?php echo $current_page === 'packages.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i> Package Management
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

<style>
.sidebar-header {
    padding: 20px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.sidebar-header h2 {
    color: white;
    margin: 0;
    font-size: 1.5rem;
}

.sidebar-header p {
    color: rgba(255,255,255,0.7);
    margin: 5px 0 0;
    font-size: 0.9rem;
}

.admin-nav i {
    width: 20px;
    margin-right: 10px;
}

.sidebar-footer {
    padding: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
    margin-top: auto;
}

.logout-btn {
    display: flex;
    align-items: center;
    color: white;
    text-decoration: none;
    padding: 10px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.logout-btn:hover {
    background: rgba(255,255,255,0.1);
}

.logout-btn i {
    margin-right: 10px;
}
</style> 