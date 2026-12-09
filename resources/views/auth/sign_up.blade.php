<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign Up Page</title>

   @vite('resources/css/app.css')
</head>
<body class="min-h-dvh flex items-center justify-center bg-green-50 p-4 sm:p-6">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 sm:p-8">

        <h1 class="text-2xl sm:text-3xl font-bold text-center text-green-900 mb-2">
            Register
        </h1>

        <p class="text-center text-gray-500 mb-6">
            Welcome! Please register your account
        </p>

        <form class="flex flex-col gap-4">
            <div>
                <label for="house_num" class="block font-medium mb-1">
                    House Number
                </label>

                <input id="house_num" 
                       type="text" 
                       placeholder="Please enter your house number" 
                       required
                       class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label for="email" class="block font-medium mb-1">
                    Email
                </label>

                <input id="email" 
                       type="text" 
                       placeholder="Please enter your email" 
                       required
                       class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label for="password" class="block font-medium mb-1">
                    Password
                </label>

                <input id="password" 
                       type="password" 
                       placeholder="Please enter your password" 
                       required
                       class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            
            <button type="submit"
                    class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold rounded-lg p-3 cursor-pointer transition-colors">
                Submit
            </button>
        </form>

        <div class="flex items-center gap-4 my-5">
            <hr class="flex-1 border-gray-300">
            <span class="text-gray-500">or</span>
            <hr class="flex-1 border-gray-300">
        </div>

        <h4 class="text-center text-sm text-gray-600">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-green-700 font-semibold hover:underline">
                Login
            </a>
        </h4>

    </div>
</body>
</html>