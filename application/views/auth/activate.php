<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activate Account - Zestta</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
    </style>
</head>
<body>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-indigo-600 mb-2">Zestta</h1>
            <p class="text-gray-600">Activate Your Account</p>
        </div>
        
        <!-- Activation Card -->
        <div class="bg-white rounded-lg shadow-xl p-8 fade-in">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Welcome, <?php echo $user['first_name']; ?>!</h2>
            <p class="text-gray-600 text-sm mb-6">Please set your password to activate your account.</p>
            
            <!-- Error Messages -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <p class="text-red-700 text-sm"><?php echo $this->session->flashdata('error'); ?></p>
                </div>
            <?php endif; ?>
            
            <form action="<?php echo base_url('activate/confirm'); ?>" method="POST" class="space-y-4">
                <!-- Hidden fields -->
                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                <input type="hidden" name="token" value="<?php echo $token; ?>">
                
                <!-- User Info (Read-only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" value="<?php echo $user['email']; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50" readonly>
                </div>
                
                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                    <input type="password" name="password" id="password" placeholder="Enter a strong password (min 8 characters)" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
                    <div class="mt-2 text-xs text-gray-600">
                        <p>✓ At least 8 characters</p>
                        <p>✓ Mix of letters and numbers recommended</p>
                    </div>
                </div>
                
                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                    <input type="password" name="password_confirm" id="password_confirm" placeholder="Confirm your password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
                </div>
                
                <!-- Password Match Indicator -->
                <div id="passwordMatch" class="text-sm text-gray-600 hidden">
                    ✅ Passwords match!
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 mt-6">
                    Activate Account
                </button>
            </form>
            
            <!-- Security Notice -->
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-blue-700 text-sm">
                    <i class="fas fa-lock mr-2"></i>
                    Your password is securely hashed using Argon2id encryption.
                </p>
            </div>
        </div>
        
        <!-- Back to Login -->
        <p class="text-center text-gray-600 text-sm mt-6">
            Already activated? <a href="<?php echo base_url('auth'); ?>" class="text-indigo-600 hover:text-indigo-700 font-semibold">Login here</a>
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirm');
    const matchIndicator = document.getElementById('passwordMatch');
    
    function checkPasswordMatch() {
        if (confirmInput.value && passwordInput.value === confirmInput.value) {
            matchIndicator.classList.remove('hidden');
            matchIndicator.textContent = '✅ Passwords match!';
            matchIndicator.classList.remove('text-red-600');
            matchIndicator.classList.add('text-green-600');
        } else if (confirmInput.value) {
            matchIndicator.classList.remove('hidden');
            matchIndicator.textContent = '❌ Passwords do not match';
            matchIndicator.classList.remove('text-green-600');
            matchIndicator.classList.add('text-red-600');
        } else {
            matchIndicator.classList.add('hidden');
        }
    }
    
    passwordInput.addEventListener('input', checkPasswordMatch);
    confirmInput.addEventListener('input', checkPasswordMatch);
});
</script>

</body>
</html>