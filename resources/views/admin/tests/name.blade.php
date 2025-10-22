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
<form method="POST" action="{{ route('admin.test.store') }}">
    @csrf
    <!-- Modal Backdrop -->
    <div class="fixed inset-0 bg-[#011E3C]/60 backdrop-blur-sm z-40 flex items-center justify-center">

        <!-- Modal Box -->
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 relative z-50">

            <!-- Header -->
            <div class="flex justify-between items-center border-b pb-3">
                <h2 class="text-base font-semibold text-sky-900">Test Name</h2>
            </div>

            <!-- Input Field -->
            <div class="mt-4">
                <label for="test_name" class="block text-sm font-medium text-sky-900 mb-1">Enter test name:</label>
                <input type="text" name="test_name" id="test_name"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-sky-600 focus:border-sky-600"
                       placeholder="Enter Test Name" required>
            </div>
            <input name="question_ids" value="{{implode(',', $questionIds)}}" hidden>
            <input type="hidden" name="subject_id" id="subject_id" value="{{ $subjectId }}">
            <!-- Footer Buttons -->
            <div class="mt-6 flex justify-end space-x-3 border-t pt-4">
                <button class="bg-sky-900 hover:bg-sky-800 text-white font-medium text-sm px-5 py-2 rounded-md">Save</button>
            </div>
        </div>
    </div>
</form>
</body>

</html>
