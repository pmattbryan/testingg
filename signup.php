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
    <!-- Registration Form -->
    <div class="p-8">
        <form id="registerForm" class="space-y-5">

            <!-- Full Name -->
            <div>
                <label class="block text-sm font-medium text-pink-700">Full Name</label>
                <div class="relative mt-1">
                    <i data-feather="user" class="absolute left-3 top-3.5 text-pink-400"></i>
                    <input type="text" class="pl-10 w-full py-3 border border-pink-300 rounded-md focus:ring-pink-500 focus:border-pink-500" placeholder="Juan Dela Cruz">
                </div>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-pink-700">Email</label>
                <div class="relative mt-1">
                    <i data-feather="mail" class="absolute left-3 top-3.5 text-pink-400"></i>
                    <input type="email" class="pl-10 w-full py-3 border border-pink-300 rounded-md focus:ring-pink-500 focus:border-pink-500" placeholder="you@email.com">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-pink-700">Password</label>
                <div class="relative mt-1">
                    <i data-feather="lock" class="absolute left-3 top-3.5 text-pink-400"></i>
                    <input type="password" class="pl-10 w-full py-3 border border-pink-300 rounded-md focus:ring-pink-500 focus:border-pink-500" placeholder="••••••••">
                </div>
            </div>

            <!-- Pet Name -->
            <div>
                <label class="block text-sm font-medium text-pink-700">Pet Name</label>
                <input type="text" class="mt-1 w-full py-3 px-3 border border-pink-300 rounded-md focus:ring-pink-500 focus:border-pink-500" placeholder="Buddy">
            </div>

            <!-- Pet Type -->
            <div>
                <label class="block text-sm font-medium text-pink-700">Furr Baby Type</label>
                <select id="petType"
                        class="mt-1 w-full py-3 px-3 border border-pink-300 rounded-md focus:ring-pink-500 focus:border-pink-500">
                    <option value="">Select pet type</option>
                    <option>Dog</option>
                    <option>Cat</option>
                    <option>Bird</option>
                    <option>Rabbit</option>
                    <option>Hamster</option>
                    <option value="custom">Other (Specify)</option>
                </select>
            </div>

            <!-- Custom Pet Type -->
            <div id="customPetContainer" class="hidden">
                <label class="block text-sm font-medium text-pink-700">Custom Pet Type</label>
                <input type="text"
                       class="mt-1 w-full py-3 px-3 border border-pink-300 rounded-md focus:ring-pink-500 focus:border-pink-500"
                       placeholder="e.g. Turtle, Snake, Hedgehog">
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full flex justify-center items-center py-3 px-4 rounded-md text-white bg-pink-600 hover:bg-pink-700 transition">
                Create Account
                <i data-feather="user-plus" class="ml-2"></i>
            </button>

        </form>

        <!-- Login Link -->
        <p class="mt-6 text-center text-sm text-pink-600">
            Already have an account?
            <a href="login.php" class="font-medium hover:underline">Log in</a>
        </p>
    </div>

    <!-- Footer -->
    <div class="bg-pink-50 px-6 py-4 text-center">
        <p class="text-xs text-pink-500">© 2023 Eaph Pet Care Services</p>
    </div>
</div>

<script>
    feather.replace();

    const petType = document.getElementById('petType');
    const customPetContainer = document.getElementById('customPetContainer');

    petType.addEventListener('change', () => {
        if (petType.value === 'custom') {
            customPetContainer.classList.remove('hidden');
        } else {
            customPetContainer.classList.add('hidden');
        }
    });
</script>

</body>
</html>
