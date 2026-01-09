<div class="fade-in">
    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Companies -->
        <div class="stat-card">
            <div class="stat-icon bg-blue-100">
                <i class="fas fa-building text-blue-600 text-2xl"></i>
            </div>
            <div class="stat-value"><?php echo $total_companies ?? 0; ?></div>
            <div class="stat-label">Total Companies</div>
        </div>
        
        <!-- Total Users -->
        <div class="stat-card">
            <div class="stat-icon bg-green-100">
                <i class="fas fa-users text-green-600 text-2xl"></i>
            </div>
            <div class="stat-value"><?php echo $total_users ?? 0; ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        
        <!-- Company Admins -->
        <div class="stat-card">
            <div class="stat-icon bg-purple-100">
                <i class="fas fa-user-tie text-purple-600 text-2xl"></i>
            </div>
            <div class="stat-value"><?php echo $total_company_admins ?? 0; ?></div>
            <div class="stat-label">Company Admins</div>
        </div>
        
        <!-- Employees -->
        <div class="stat-card">
            <div class="stat-icon bg-orange-100">
                <i class="fas fa-user text-orange-600 text-2xl"></i>
            </div>
            <div class="stat-value"><?php echo $total_employees ?? 0; ?></div>
            <div class="stat-label">Employees</div>
        </div>
    </div>
    
    <!-- Admin Wallet Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">Your Wallet</h3>
            <button onclick="openRechargeModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-plus mr-2"></i> Recharge
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="border-l-4 border-green-500 pl-4">
                <p class="text-gray-600 text-sm">Current Balance</p>
                <p class="text-3xl font-bold text-green-600 mt-2">
                    ₹<?php echo number_format($admin_wallet['balance'] ?? 0, 2); ?>
                </p>
            </div>
            
            <div class="border-l-4 border-blue-500 pl-4">
                <p class="text-gray-600 text-sm">Status</p>
                <p class="text-lg font-semibold mt-2">
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                        <?php echo $admin_wallet['is_frozen'] ? 'Frozen' : 'Active'; ?>
                    </span>
                </p>
            </div>
            
            <div class="border-l-4 border-purple-500 pl-4">
                <p class="text-gray-600 text-sm">Wallet ID</p>
                <p class="text-sm font-mono text-gray-800 mt-2 break-all">
                    <?php echo substr($admin_wallet['uuid'] ?? '', 0, 12) . '...'; ?>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Recent Transactions -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">Recent Transactions</h3>
            <a href="<?php echo base_url('wallet/transactions'); ?>" class="text-indigo-600 hover:text-indigo-700 text-sm font-semibold">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Transaction ID</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Type</th>
                        <th class="text-right py-3 px-4 font-semibold text-gray-700">Amount</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recent_transactions)): ?>
                        <?php foreach ($recent_transactions as $txn): ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-4 font-mono text-gray-800">
                                    <?php echo substr($txn['transaction_id'], 0, 15) . '...'; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        <?php 
                                            $badge_classes = [
                                                'allocation' => 'bg-blue-100 text-blue-800',
                                                'transfer' => 'bg-purple-100 text-purple-800',
                                                'spend' => 'bg-orange-100 text-orange-800',
                                                'reversal' => 'bg-red-100 text-red-800'
                                            ];
                                            echo $badge_classes[$txn['transaction_type']] ?? 'bg-gray-100 text-gray-800';
                                        ?>
                                    ">
                                        <?php echo ucfirst($txn['transaction_type']); ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-semibold">
                                    <span class="<?php echo $txn['amount'] > 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                        <?php echo ($txn['amount'] > 0 ? '+' : '') . number_format($txn['amount'], 2); ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        <?php echo $txn['status'] === 'success' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>
                                    ">
                                        <?php echo ucfirst($txn['status']); ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-gray-600 text-sm">
                                    <?php echo date('Y-m-d H:i', strtotime($txn['created_at'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-600">
                                No transactions yet
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

    </div>
    
    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 p-6 text-center text-gray-600 text-sm">
        <p>&copy; 2024 Zestta Wallet System. All rights reserved.</p>
    </footer>
</div>