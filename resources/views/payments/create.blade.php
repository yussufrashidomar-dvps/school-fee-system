<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class= "bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-1">Ingiza Malipo Mapya</h2>

        <from action="{{route('payments.store')}}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-grey-700">student ID<label>
                <input type="text" name="student_id" required
                class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="weka_id">
            </div>

            <div>
                <label class="block text-sm font-medium text-grey-700">Receipt Number<label>
                <input type="text" name="receipt_number" required
                class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="weka_receipt_no">
            </div>

            <div>
                <label class="block text-sm font-medium text-grey-700">Amount<label>
                <input type="number" name="amount" required
                class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="weka_kiwango_Tsh-">
            </div>

            <div>
                <label class="block text-sm font-medium text-grey-700">Bank Name<label>
                <input type="text" name="bank_name" required
                class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="weka_jina_la_bank">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transform transition-all duration-300 ease-in-out
                hover:-translate-y-1 hover:translate-x-1
                active:translate-y-0 active:translate-x-0 active:scale-95">
                    Save
            </button>


        </from>

        <a href="{{route('payments.index')}}" class="block text-center text-sm text-blue-600 mt-4 hover:underline">Return to list</a>

    </div>
</body>
</html>