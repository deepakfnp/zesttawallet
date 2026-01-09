<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800"><?php echo $company['name']; ?></h1>
            <p class="text-gray-600"><?php echo $company['address']; ?></p>
        </div>
        <a href="<?php echo base_url('companies/edit/' . $company['id']); ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
    
    <!-- Alert Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <p class="text-green-700"><?php echo $this->session->flashdata('success'); ?></p>
        </div>
    <?php endif; ?>
    
    <!-- Company Details -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Company Information</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-600">Email</p>
                    <p class="font-semibold text-gray-800"><?php echo $company['email']; ?></p>
                </div>
                <div>
                    <p class="text-gray-600">Phone</p>
                    <p class="font-semibold text-gray-800"><?php echo $company['phone']; ?></p>
                </div>
                <div>
                    <p class="text-gray-600">Status</p>
                    <p class="font-semibold text-gray-800">
                        <span class="px-3 py-1 rounded-full text-xs <?php echo $company['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                            <?php echo ucfirst($company['status']); ?>
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-gray-600">Created</p>
                    <p class="font-semibold text-gray-800"><?php echo date('Y-m-d H:i', strtotime($company['created_at'])); ?></p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Users in Company</h2>
            <div class="space-y-3">
                <div class="text-center py-4">
                    <p class="text-3xl font-bold text-indigo-600"><?php echo isset($total_users) ? $total_users : 0; ?></p>
                    <p class="text-gray-600">Total Users</p>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="bg-blue-50 p-3 rounded">
                        <p class="text-blue-600 font-semibold"><?php echo count($company_admins); ?></p>
                        <p class="text-gray-600">Admins</p>
                    </div>
                    <div class="bg-purple-50 p-3 rounded">
                        <p class="text-purple-600 font-semibold"><?php echo count($subadmins); ?></p>
                        <p class="text-gray-600">Subadmins</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded col-span-2">
                        <p class="text-orange-600 font-semibold"><?php echo count($employees); ?></p>
                        <p class="text-gray-600">Employees</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Back Button -->
    <div>
        <a href="<?php echo base_url('companies'); ?>" class="text-indigo-600 hover:underline">
            <i class="fas fa-arrow-left"></i> Back to Companies
        </a>
    </div>
</div>