<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-4xl mx-auto">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-grey-800 ">Orodha ya Malipo</h2>
            <a href="{{route('payments.create')}}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-1g font-medium">Malipo Mapya</a>

        </div>


    </div>
</body>
</html>