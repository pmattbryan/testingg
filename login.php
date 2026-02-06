<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eaph Pet Care Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff5f7;
        }
        .login-container {
            box-shadow: 0 10px 30px rgba(236, 72, 153, 0.1);
        }
        .paw-decoration {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="login-container bg-white rounded-2xl overflow-hidden w-full max-w-md">
        <!-- Header with cute pet illustration -->
        <div class="bg-pink-100 p-6 text-center relative">
            <div class="absolute top-4 left-4 paw-decoration">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#ec4899" stroke="#ec4899">
                    <path d="M12 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM5 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM19 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                    <path d="M7.5 15a4.5 4.5 0 0 0-4.5 4.5V21h18v-1.5a4.5 4.5 0 0 0-4.5-4.5h-9z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-pink-600">Eaph Pet Care Services</h1>
            <p class="text-pink-500 mt-1">Veterinary Clinic Portal</p>
            <div class="absolute top-4 right-4 paw-decoration">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#ec4899" stroke="#ec4899">
                    <path d="M12 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM5 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM19 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                    <path d="M7.5 15a4.5 4.5 0 0 0-4.5 4.5V21h18v-1.5a4.5 4.5 0 0 0-4.5-4.5h-9z"/>
                </svg>
            </div>
        </div>

        <!-- Login Form -->
        <div class="p-8">
            <form class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-pink-700">Email</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-feather="mail" class="text-pink-400"></i>
                        </div>
                        <input type="email" id="email" name="email" class="focus:ring-pink-500 focus:border-pink-500 block w-full pl-10 sm:text-sm border-pink-300 rounded-md py-3" placeholder="your@email.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-pink-700">Password</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-feather="lock" class="text-pink-400"></i>
                        </div>
                        <input type="password" id="password" name="password" class="focus:ring-pink-500 focus:border-pink-500 block w-full pl-10 sm:text-sm border-pink-300 rounded-md py-3" placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-pink-600 focus:ring-pink-500 border-pink-300 rounded">
                        <label for="remember-me" class="ml-2 block text-sm text-pink-700">Remember me</label>
                    </div>

                    <div class="text-sm">
                        <a href="#" class="font-medium text-pink-600 hover:text-pink-500">Forgot password?</a>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-pink-600 hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition duration-150">
                        Sign in
                        <i data-feather="log-in" class="ml-2"></i>
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-pink-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-pink-500">New to our clinic?</span>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="button" onclick="window.location.href='signup.php'" class="w-full flex justify-center py-3 px-4 border border-pink-300 rounded-md shadow-sm text-sm font-medium text-pink-700 bg-white hover:bg-pink-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition duration-150">
                        Create an account
                        <i data-feather="user-plus" class="ml-2"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-pink-50 px-6 py-4 text-center">
            <p class="text-xs text-pink-500">© 2023 Paws & Purrs Veterinary Clinic. All rights reserved.</p>
        </div>
    </div>

    <script>
        feather.replace();
        
        // Simple form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                alert('Please fill in all fields');
                return;
            }
            
            // Here you would typically send the data to your server
            console.log('Login attempt with:', { email, password });
            alert('Login successful! Redirecting...');
            // window.location.href = '/dashboard'; // Uncomment for actual redirect
        });
    </script>

</body>
</html>