<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Company</h1>
        
        <!-- Error Messages -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <p class="text-red-700 text-sm"><?php echo $this->session->flashdata('error'); ?></p>
            </div>
        <?php endif; ?>
        
        <form action="<?php echo base_url('companies/update/' . $company['id']); ?>" method="POST" class="space-y-6">
            <!-- Company Name (Read-only) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Company Name</label>
                <input type="text" value="<?php echo $company['name']; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50" readonly>
            </div>
            
            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="<?php echo $company['email']; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <!-- Phone -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                <input type="tel" name="phone" value="<?php echo $company['phone']; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <!-- Address -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                <textarea name="address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"><?php echo $company['address']; ?></textarea>
            </div>
            
            <!-- City, State, Country, Zip -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="city" placeholder="City" value="<?php echo $company['city']; ?>" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <input type="text" name="state" placeholder="State" value="<?php echo $company['state']; ?>" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <input type="text" name="country" placeholder="Country" value="<?php echo $company['country']; ?>" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <input type="text" name="zip_code" placeholder="Zip Code" value="<?php echo $company['zip_code']; ?>" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="active" <?php echo $company['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo $company['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            
            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition">
                    <i class="fas fa-save mr-2"></i> Save Changes
                </button>
                <a href="<?php echo base_url('companies/view/' . $company['id']); ?>" class="border border-gray-300 text-gray-700 font-semibold py-2 px-6 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>