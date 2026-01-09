<div class="space-y-6">
    <!-- Header with Create Button -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Users Management</h1>
            <p class="text-gray-600 text-sm mt-1">Total: <?php echo isset($total_users) ? $total_users : 0; ?> users</p>
        </div>
        <a href="<?php echo base_url('users/create'); ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Create User
        </a>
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
    
    <!-- Role Filter -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="flex gap-2 flex-wrap">
            <a href="<?php echo base_url('users'); ?>" class="px-4 py-2 rounded-lg <?php echo !$selected_role ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                All Roles
            </a>
            <a href="<?php echo base_url('users?role=' . ROLE_ZESTTA_ADMIN); ?>" class="px-4 py-2 rounded-lg <?php echo $selected_role === ROLE_ZESTTA_ADMIN ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                <i class="fas fa-crown mr-1"></i> Zestta Admin
            </a>
            <a href="<?php echo base_url('users?role=' . ROLE_COMPANY_ADMIN); ?>" class="px-4 py-2 rounded-lg <?php echo $selected_role === ROLE_COMPANY_ADMIN ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                <i class="fas fa-building mr-1"></i> Company Admin
            </a>
            <a href="<?php echo base_url('users?role=' . ROLE_SUBADMIN); ?>" class="px-4 py-2 rounded-lg <?php echo $selected_role === ROLE_SUBADMIN ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                <i class="fas fa-user-tie mr-1"></i> Subadmin
            </a>
            <a href="<?php echo base_url('users?role=' . ROLE_EMPLOYEE); ?>" class="px-4 py-2 rounded-lg <?php echo $selected_role === ROLE_EMPLOYEE ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                <i class="fas fa-user mr-1"></i> Employee
            </a>
        </div>
    </div>
    
    <!-- Users Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Name</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Email</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Role</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Company</th>
                    <th class="text-right px-6 py-3 font-semibold text-gray-700">Wallet Balance</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Status</th>
                    <th class="text-center px-6 py-3 font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $u): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                <a href="<?php echo base_url('users/view/' . $u['id']); ?>" class="text-indigo-600 hover:underline">
                                    <?php echo $u['first_name'] . ' ' . $u['last_name']; ?>
                                </a>
                            </td>
                            <td class="px-6 py-4 text-gray-600"><?php echo $u['email']; ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                    <?php echo ucfirst(str_replace('_', ' ', $u['role'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600"><?php echo $u['company_name']; ?></td>
                            <td class="px-6 py-4 text-right font-semibold text-gray-800">
                                ₹<?php echo number_format($u['wallet_balance'], 2); ?>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $u['status'] === 'active' ? 'bg-green-100 text-green-800' : ($u['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'); ?>">
                                    <?php echo ucfirst($u['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="<?php echo base_url('users/view/' . $u['id']); ?>" class="text-blue-600 hover:text-blue-800" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo base_url('users/edit/' . $u['id']); ?>" class="text-indigo-600 hover:text-indigo-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-600">
                            <p class="mb-3">No users found</p>
                            <a href="<?php echo base_url('users/create'); ?>" class="text-indigo-600 hover:underline">Create the first user</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if (isset($total_pages) && $total_pages > 1): ?>
        <div class="flex justify-center gap-2">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="<?php echo base_url('users?page=' . $i . ($selected_role ? '&role=' . $selected_role : '')); ?>" class="px-4 py-2 rounded-lg <?php echo $i === $current_page ? 'bg-indigo-600 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>