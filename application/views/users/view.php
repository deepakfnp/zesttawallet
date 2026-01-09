<!-- application/views/users/view.php -->

<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800"><?php echo $view_user['first_name'] . ' ' . $view_user['last_name']; ?></h1>
            <p class="text-gray-600"><?php echo $view_user['email']; ?></p>
        </div>
        <div class="flex gap-2">
            <a href="<?php echo base_url('users/edit/' . $view_user['id']); ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="<?php echo base_url('users/delete/' . $view_user['id']); ?>" method="POST" style="display:inline;">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition" onclick="return confirm('Are you sure you want to delete this user?')">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>
    
    <!-- Alert Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <p class="text-green-700"><?php echo $this->session->flashdata('success'); ?></p>
        </div>
    <?php endif; ?>
    
    <?php if ($this->session->flashdata('error')): ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <p class="text-red-700"><?php echo $this->session->flashdata('error'); ?></p>
        </div>
    <?php endif; ?>
    
    <!-- User Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">User Information</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-600">Email</p>
                    <p class="font-semibold text-gray-800"><?php echo $view_user['email']; ?></p>
                </div>
                <div>
                    <p class="text-gray-600">Phone</p>
                    <p class="font-semibold text-gray-800"><?php echo $view_user['phone'] ?? '-'; ?></p>
                </div>
                <div>
                    <p class="text-gray-600">Role</p>
                    <p class="font-semibold text-gray-800">
                        <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                            <?php echo ucfirst(str_replace('_', ' ', $view_user['role'])); ?>
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-gray-600">Status</p>
                    <p class="font-semibold text-gray-800">
                        <span class="px-3 py-1 rounded-full text-xs <?php echo $view_user['status'] === 'active' ? 'bg-green-100 text-green-800' : ($view_user['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'); ?>">
                            <?php echo ucfirst($view_user['status']); ?>
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-gray-600">Created At</p>
                    <p class="font-semibold text-gray-800"><?php echo date('Y-m-d H:i', strtotime($view_user['created_at'])); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Company & Wallet -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Company & Wallet</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-600">Company</p>
                    <p class="font-semibold text-gray-800"><?php echo $company ? $company['name'] : 'Zestta'; ?></p>
                </div>
                <?php if ($wallet): ?>
                    <div>
                        <p class="text-gray-600">Wallet Balance</p>
                        <p class="font-semibold text-lg text-indigo-600">₹<?php echo number_format($wallet['balance'], 2); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Wallet Status</p>
                        <p class="font-semibold">
                            <span class="px-3 py-1 rounded-full text-xs <?php echo $wallet['is_frozen'] ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'; ?>">
                                <?php echo $wallet['is_frozen'] ? 'Frozen' : 'Active'; ?>
                            </span>
                        </p>
                    </div>
                    <div class="pt-3 border-t">
                        <form action="<?php echo base_url('users/toggleFreeze/' . $view_user['id']); ?>" method="POST" style="display:inline;">
                            <button type="submit" class="text-sm <?php echo $wallet['is_frozen'] ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-red-100 text-red-700 hover:bg-red-200'; ?> px-3 py-1 rounded transition font-semibold">
                                <?php echo $wallet['is_frozen'] ? '🔓 Unfreeze Wallet' : '🔒 Freeze Wallet'; ?>
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <div>
                        <p class="text-gray-600">Wallet</p>
                        <p class="text-gray-800 text-sm italic">No wallet (Employee users do not have wallets)</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Employee Details (if employee) -->
    <?php if ($view_user['role'] === 'employee' && $employee_details): ?>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Employee Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div>
                    <p class="text-gray-600">Employee ID</p>
                    <p class="font-semibold text-gray-800"><?php echo $employee_details['employee_id'] ?? '-'; ?></p>
                </div>
                <div>
                    <p class="text-gray-600">Gender</p>
                    <p class="font-semibold text-gray-800"><?php echo ucfirst($employee_details['gender'] ?? '-'); ?></p>
                </div>
                <div>
                    <p class="text-gray-600">Department</p>
                    <p class="font-semibold text-gray-800"><?php echo $employee_details['department'] ?? '-'; ?></p>
                </div>
                <div>
                    <p class="text-gray-600">Designation</p>
                    <p class="font-semibold text-gray-800"><?php echo $employee_details['designation'] ?? '-'; ?></p>
                </div>
                <div>
                    <p class="text-gray-600">Employment Type</p>
                    <p class="font-semibold text-gray-800"><?php echo ucfirst(str_replace('_', ' ', $employee_details['employment_type'] ?? '-')); ?></p>
                </div>
                <div>
                    <p class="text-gray-600">Address</p>
                    <p class="font-semibold text-gray-800"><?php echo $employee_details['address'] ?? '-'; ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Status Change Buttons -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">User Actions</h2>
        <div class="flex gap-4 flex-wrap">
            <form action="<?php echo base_url('users/toggleStatus/' . $view_user['id']); ?>" method="POST" style="display:inline;">
                <button type="submit" class="<?php echo $view_user['status'] === 'active' ? 'bg-gray-100 text-gray-700 hover:bg-gray-200' : 'bg-green-100 text-green-700 hover:bg-green-200'; ?> px-4 py-2 rounded-lg transition font-semibold text-sm">
                    <?php echo $view_user['status'] === 'active' ? '⏸ Deactivate User' : '✅ Activate User'; ?>
                </button>
            </form>
        </div>
    </div>
    
    <!-- Back Button -->
    <div>
        <a href="<?php echo base_url('users'); ?>" class="text-indigo-600 hover:underline">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>
</div>