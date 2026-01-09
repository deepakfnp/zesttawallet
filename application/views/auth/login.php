<!-- application/views/auth/login.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zestta - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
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
        
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top: 3px solid white;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="w-full max-w-md">
        <!-- Logo/Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-indigo-600 mb-2">Zestta</h1>
            <p class="text-gray-600">Wallet & Access Management System</p>
        </div>
        
        <!-- Login Card -->
        <div class="bg-white rounded-lg shadow-xl p-8 fade-in">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Login to Your Account</h2>
            
            <!-- Error Message -->
            <div id="errorAlert" class="hidden mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-red-700 text-sm" id="errorText"></p>
            </div>
            
            <!-- Success Message -->
            <div id="successAlert" class="hidden mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-green-700 text-sm" id="successText"></p>
            </div>
            
            <!-- Step 1: Email & Password -->
            <div id="step1" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        placeholder="you@example.com"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                    />
                    <p class="text-red-500 text-sm mt-1 hidden" id="emailError"></p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password" 
                            placeholder="••••••••"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                        />
                        <button type="button" class="absolute right-3 top-2.5 text-gray-600 hover:text-gray-800" onclick="togglePasswordVisibility()">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-red-500 text-sm mt-1 hidden" id="passwordError"></p>
                </div>
                
                <button 
                    type="button"
                    onclick="submitLogin()"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center"
                    id="loginBtn"
                >
                    <span id="loginBtnText">Sign In</span>
                    <div id="loginBtnSpinner" class="hidden spinner ml-2" style="width: 16px; height: 16px;"></div>
                </button>
            </div>
            
            <!-- Step 2: OTP Verification -->
            <div id="step2" class="hidden space-y-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <p class="text-blue-700 text-sm">We've sent a 6-digit OTP to your email. Please enter it below.</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Enter OTP</label>
                    <input 
                        type="text" 
                        id="otp" 
                        placeholder="000000"
                        maxlength="6"
                        inputmode="numeric"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition text-center text-2xl tracking-widest"
                    />
                    <p class="text-red-500 text-sm mt-1 hidden" id="otpError"></p>
                </div>
                
                <p class="text-center text-gray-600 text-sm">
                    Expires in <span id="otpTimer" class="font-semibold">10:00</span>
                </p>
                
                <button 
                    type="button"
                    onclick="submitOTP()"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center"
                    id="otpBtn"
                >
                    <span id="otpBtnText">Verify OTP</span>
                    <div id="otpBtnSpinner" class="hidden spinner ml-2" style="width: 16px; height: 16px;"></div>
                </button>
                
                <button 
                    type="button"
                    onclick="goBackToLogin()"
                    class="w-full border border-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg hover:bg-gray-50 transition duration-200"
                >
                    Back to Login
                </button>
            </div>
        </div>
        
        <!-- Footer -->
        <p class="text-center text-gray-600 text-sm mt-6">
            Need help? <a href="#" class="text-indigo-600 hover:text-indigo-700 font-semibold">Contact Support</a>
        </p>
    </div>
</div>
<?php echo base_url(); ?>

<script>
const API_BASE = '<?php echo base_url(); ?>';
let currentUserId = null;
let otpTimerInterval = null;

function showError(message, step = 1) {
    const errorAlert = document.getElementById('errorAlert');
    const errorText = document.getElementById('errorText');
    errorText.textContent = message;
    errorAlert.classList.remove('hidden');
    setTimeout(() => errorAlert.classList.add('hidden'), 5000);
}

function showSuccess(message, step = 1) {
    const successAlert = document.getElementById('successAlert');
    const successText = document.getElementById('successText');
    successText.textContent = message;
    successAlert.classList.remove('hidden');
}

function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
}

function submitLogin() {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    
    // Clear previous errors
    document.getElementById('errorAlert').classList.add('hidden');
    
    // Validation
    if (!email || !password) {
        showError('Please fill in all fields');
        return;
    }
    
    if (!email.includes('@')) {
        showError('Please enter a valid email');
        return;
    }
    
    if (password.length < 6) {
        showError('Password must be at least 6 characters');
        return;
    }
    
    const loginBtn = document.getElementById('loginBtn');
    const loginBtnText = document.getElementById('loginBtnText');
    const loginBtnSpinner = document.getElementById('loginBtnSpinner');
    
    loginBtn.disabled = true;
    loginBtnText.textContent = 'Signing in...';
    loginBtnSpinner.classList.remove('hidden');
    
    // Make request
    fetch(API_BASE + 'auth/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            email: email,
            password: password
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            currentUserId = data.user_id;
            showSuccess('OTP sent to your email. Please check your inbox.');
            
            // Switch to OTP step
            document.getElementById('step1').classList.add('hidden');
            document.getElementById('step2').classList.remove('hidden');
            document.getElementById('otp').focus();
            
            // Start OTP timer
            startOTPTimer();
        } else {
            showError(data.error || 'Login failed');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('An error occurred. Please try again.');
    })
    .finally(() => {
        loginBtn.disabled = false;
        loginBtnText.textContent = 'Sign In';
        loginBtnSpinner.classList.add('hidden');
    });
}

function submitOTP() {
    const otp = document.getElementById('otp').value.trim();
    
    // Clear previous errors
    document.getElementById('errorAlert').classList.add('hidden');
    
    if (!otp || otp.length !== 6) {
        showError('Please enter a valid 6-digit OTP');
        return;
    }
    
    if (!currentUserId) {
        showError('Session expired. Please login again.');
        goBackToLogin();
        return;
    }
    
    const otpBtn = document.getElementById('otpBtn');
    const otpBtnText = document.getElementById('otpBtnText');
    const otpBtnSpinner = document.getElementById('otpBtnSpinner');
    
    otpBtn.disabled = true;
    otpBtnText.textContent = 'Verifying...';
    otpBtnSpinner.classList.remove('hidden');
    
    fetch(API_BASE + 'auth/verifyOTP', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            user_id: currentUserId,
            otp: otp
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('Login successful! Redirecting...');
            clearInterval(otpTimerInterval);
            
            // Store tokens in localStorage
            localStorage.setItem('access_token', data.tokens.access_token);
            localStorage.setItem('refresh_token', data.tokens.refresh_token);
            
            // Redirect based on role
            setTimeout(() => {
                window.location.href = API_BASE + 'dashboard';
            }, 1500);
        } else {
            showError(data.error || 'OTP verification failed');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('An error occurred. Please try again.');
    })
    .finally(() => {
        otpBtn.disabled = false;
        otpBtnText.textContent = 'Verify OTP';
        otpBtnSpinner.classList.add('hidden');
    });
}

function goBackToLogin() {
    document.getElementById('step1').classList.remove('hidden');
    document.getElementById('step2').classList.add('hidden');
    document.getElementById('email').focus();
    clearInterval(otpTimerInterval);
    currentUserId = null;
    document.getElementById('otp').value = '';
}

function startOTPTimer(duration = 600) {
    let timeLeft = duration;
    const timerElement = document.getElementById('otpTimer');
    
    otpTimerInterval = setInterval(() => {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        
        if (timeLeft <= 0) {
            clearInterval(otpTimerInterval);
            showError('OTP has expired. Please login again.');
            goBackToLogin();
        }
        
        timeLeft--;
    }, 1000);
}

// Auto-submit on OTP complete
document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.getElementById('otp');
    if (otpInput) {
        otpInput.addEventListener('input', (e) => {
            // Remove non-numeric characters
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
            
            // Auto-submit when 6 digits entered
            if (e.target.value.length === 6) {
                setTimeout(submitOTP, 300);
            }
        });
    }
});

// Enter key support
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('email')?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') submitLogin();
    });
    
    document.getElementById('password')?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') submitLogin();
    });
    
    document.getElementById('otp')?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') submitOTP();
    });
});
</script>

</body>
</html>