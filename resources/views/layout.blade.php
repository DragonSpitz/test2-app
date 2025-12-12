<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project App</title>
    <!-- Load Tailwind CSS for easy styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Simple style override for Tailwind forms */
        input[type="text"], input[type="url"] {
            @apply w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500;
        }
        .btn {
            @apply inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500;
        }
        .btn-green {
            @apply bg-green-600 hover:bg-green-700 focus:ring-green-500;
        }
        .btn-red {
            @apply bg-red-600 hover:bg-red-700 focus:ring-red-500;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-900">
    
    <main class="max-w-4xl min-h-screen p-8 mx-auto bg-white rounded-lg shadow-md mt-14">
        <!-- This is where our content will be injected -->
        @yield('content')
    </main>

</body>
</html>