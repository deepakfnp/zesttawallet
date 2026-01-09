<div class="sidebar">
    <div class="p-6 border-b border-white border-opacity-20">
        <h1 class="text-white text-2xl font-bold">
            <i class="fas fa-wallet mr-2"></i>Zestta
        </h1>
        <p class="text-white text-opacity-70 text-sm">Wallet System</p>
    </div>
    
    <nav class="p-4">
        <!-- Zestta Admin Navigation -->
        <?php if ($user_role === 'zestta_admin'): ?>
            <a href="<?php echo base_url('dashboard_admin'); ?>" class="nav-item active">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?php echo base_url('companies'); ?>" class="nav-item">
                <i class="fas fa-building"></i>
                <span>Companies</span>
            </a>
            <a href="<?php echo base_url('users'); ?>" class="nav-item">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            <a href="<?php echo base_url('wallet/balance'); ?>" class="nav-item">
                <i class="fas fa-wallet"></i>
                <span>Wallets</span>
            </a>
            <a href="<?php echo base_url('wallet/transactions'); ?>" class="nav-item">
                <i class="fas fa-exchange-alt"></i>
                <span>Transactions</span>
            </a>
            <a href="<?php echo base_url('approvals'); ?>" class="nav-item">
                <i class="fas fa-check-circle"></i>
                <span>Approvals</span>
            </a>
            <a href="<?php echo base_url('notifications'); ?>" class="nav-item">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
            </a>
            <a href="<?php echo base_url('services'); ?>" class="nav-item">
                <i class="fas fa-cogs"></i>
                <span>Services</span>
            </a>
            
            <hr class="border-white border-opacity-20 my-4">
            
            <a href="<?php echo base_url('auth/logout'); ?>" class="nav-item text-red-200 hover:bg-red-500 hover:bg-opacity-30">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        <?php else: ?>
            <p class="text-white text-opacity-70 text-sm p-4">Navigation for this role coming soon</p>
        <?php endif; ?>
    </nav>
    
    <!-- User Profile at Bottom -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-white border-opacity-20">
        <div class="bg-white bg-opacity-10 rounded p-3 mb-3 text-white text-sm">
            <p class="font-semibold"><?php echo $user_name; ?></p>
            <p class="text-opacity-70 text-white text-xs capitalize">
                <?php echo str_replace('_', ' ', $user_role); ?>
            </p>
        </div>
    </div>
</div>

<!-- Main Content Area -->
<div class="main-content">
    <!-- Header -->
    <div class="header">
        <div>
            <h2 class="text-2xl font-bold text-gray-800"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h2>
            <p class="text-gray-600 text-sm mt-1"><?php echo isset($page_subtitle) ? $page_subtitle : ''; ?></p>
        </div>
        
        <div class="flex items-center gap-4">
            <!-- Notifications -->
            <div class="relative">
                <a href="<?php echo base_url('notifications'); ?>" class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                </a>
            </div>
            
            <!-- User Profile -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                    <?php echo substr($user_name, 0, 1); ?>
                </div>
                <div class="hidden sm:block">
                    <p class="font-semibold text-gray-800 text-sm"><?php echo $user_name; ?></p>
                    <p class="text-gray-600 text-xs capitalize">
                        <?php echo str_replace('_', ' ', $user_role); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Content Area -->
    <div class="content fade-in">
        <!-- Views will be loaded here -->