<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Toast Test Page</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-6">Toast Notification Test</h1>
        
        <div class="space-y-4">
            <button onclick="window.toast.success('Success! This is a success message.')" class="w-full bg-green-500 text-white px-6 py-3 rounded-md hover:bg-green-600">
                Test Success Toast
            </button>
            
            <button onclick="window.toast.error('Error! Something went wrong.')" class="w-full bg-red-500 text-white px-6 py-3 rounded-md hover:bg-red-600">
                Test Error Toast
            </button>
            
            <button onclick="window.toast.warning('Warning! Please be careful.')" class="w-full bg-yellow-500 text-white px-6 py-3 rounded-md hover:bg-yellow-600">
                Test Warning Toast
            </button>
            
            <button onclick="window.toast.info('Info: Here is some information.')" class="w-full bg-blue-500 text-white px-6 py-3 rounded-md hover:bg-blue-600">
                Test Info Toast
            </button>
            
            <hr class="my-6">
            
            <h2 class="text-xl font-bold mb-4">Cart Test</h2>
            <form action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="product_id" value="1">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="w-full bg-black text-white px-6 py-3 rounded-md hover:bg-gray-800">
                    Add to Cart (Product ID: 1)
                </button>
            </form>
        </div>
        
        <div class="mt-8 p-4 bg-gray-50 rounded">
            <h3 class="font-bold mb-2">Console Output:</h3>
            <p class="text-sm text-gray-600">Open browser console (F12) to see debug messages</p>
        </div>
    </div>
    
    <script src="{{ asset('js/toast.js') }}"></script>
    <script src="{{ asset('js/cart.js') }}"></script>
    
    <script>
        console.log('Test page loaded');
        console.log('Toast available:', typeof window.toast);
        console.log('Cart available:', typeof window.Cart);
    </script>
</body>
</html>
