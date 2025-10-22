<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Academy')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    @vite('resources/css/app.css') <!-- or your preferred asset method -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

<header class="bg-white shadow ">
    <div class="max-w-screen-xl  px-4 py-3 flex items-center justify-between">

        <!-- Logo -->
        <a href="#" class="text-3xl font-bold">
            <span class="text-pink-600 font-bold ">Q</span><span class="text-pink-600">uiz</span><span class="text-sky-900">are</span>
        </a>
                <div class="flex justify-center h-[35px] w-[130px] rounded-xl items-center bg-pink-600 mr-[-580px]">
                    <a href="{{ route('school.login') }}">
                        <span class="text-white">LOG IN</span>
                    </a>
                </div>
    </div>
</header>


<main class="min-h-screen py-6 px-4">
    <div class="flex justify-center items-center">
        <div style="height: 200px" class="bg-white p-2 rounded-lg shadow-lg w-full max-w-md">
            <div class="ml-5 mt-5 text-[#164273] text-[20px] mb-10 ">
                <p>Close Your Browser</p>
            </div>
            <div class="ml-5 mt-5 text-[#6A6A6A ] text-[16px] ">
                <p>Close your browser to log out.</p>
            </div>
        </div>
    </div>

</main>
</body>
</html>
