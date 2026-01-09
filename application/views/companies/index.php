<div class="space-y-6">
    <!-- Header with Create Button -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Companies</h1>
            <p class="text-gray-600 text-sm mt-1">Total: <?php echo isset($total_companies) ? $total_companies : 0; ?> companies registered</p>
        </div>
        <a href="<?php echo base_url('companies/create'); ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Create Company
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
    
    <!-- Companies Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Company Name</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Email</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Phone</th>
                    <th class="text-center px-6 py-3 font-semibold text-gray-700">Users</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Status</th>
                    <th class="text-left px-6 py-3 font-semibold text-gray-700">Created</th>
                    <th class="text-center px-6 py-3 font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($companies)): ?>
                    <?php foreach ($companies as $company): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                <a href="<?php echo base_url('companies/view/' . $company['id']); ?>" class="text-indigo-600 hover:underline">
                                    <?php echo $company['name']; ?>
                                </a>
                            </td>
                            <td class="px-6 py-4 text-gray-600"><?php echo $company['email'] ?? '-'; ?></td>
                            <td class="px-6 py-4 text-gray-600"><?php echo $company['phone'] ?? '-'; ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    <?php echo $company['user_count']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $company['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>">
                                    <?php echo ucfirst($company['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 text-xs">
                                <?php echo date('Y-m-d', strtotime($company['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="<?php echo base_url('companies/view/' . $company['id']); ?>" class="text-blue-600 hover:text-blue-800" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo base_url('companies/edit/' . $company['id']); ?>" class="text-indigo-600 hover:text-indigo-800" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-600">
                            <p class="mb-3">No companies found</p>
                            <a href="<?php echo base_url('companies/create'); ?>" class="text-indigo-600 hover:underline">Create the first company</a>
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
                <a href="<?php echo base_url('companies?page=' . $i); ?>" class="px-4 py-2 rounded-lg <?php echo $i === $current_page ? 'bg-indigo-600 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>