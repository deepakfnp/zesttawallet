<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Create New Company</h1>
        
        <!-- Error Messages -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <p class="text-red-700 text-sm"><?php echo $this->session->flashdata('error'); ?></p>
            </div>
        <?php endif; ?>
        
        <form action="<?php echo base_url('companies/store'); ?>" method="POST" class="space-y-6">
            <!-- Company Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Company Name *</label>
                <input type="text" name="name" placeholder="Enter company name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
            </div>
            
            <!-- Registration Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Registration Number</label>
                <input type="text" name="registration_number" placeholder="e.g., CIN1234567890" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                <input type="email" name="email" placeholder="company@example.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
            </div>
            
            <!-- Phone -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                <input type="tel" name="phone" placeholder="+91-9876543210" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
            </div>
            
            <!-- Address -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Address *</label>
                <textarea name="address" rows="3" placeholder="Company address" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required></textarea>
            </div>
            
            <!-- City, State, Country, Zip -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="city" placeholder="City" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <input type="text" name="state" placeholder="State" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <input type="text" name="country" placeholder="Country" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <input type="text" name="zip_code" placeholder="Zip Code" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition">
                    <i class="fas fa-save mr-2"></i> Create Company
                </button>
                <a href="<?php echo base_url('companies'); ?>" class="border border-gray-300 text-gray-700 font-semibold py-2 px-6 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
