@extends('layouts.app')

@section('title', 'Shopping Cart - Voie')

@section('content')

<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

        @if($cartItems->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                    <div class="bg-white border border-gray-200 rounded-lg p-4 sm:p-6 flex flex-col sm:flex-row gap-4 shadow-sm hover:shadow-md transition">
                        <div class="flex-shrink-0">
                            @if($item->product->images->first())
                                <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" alt="{{ $item->product->name }}" class="w-24 h-24 object-contain">
                            @else
                                <div class="w-24 h-24 bg-gray-100 flex items-center justify-center text-gray-400 text-xs">No Image</div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                <a href="{{ route('products.show', $item->product->slug) }}" class="hover:text-gray-600">{{ $item->product->name }}</a>
                            </h3>
                            <p class="text-gray-600 mb-2">₹{{ number_format($item->price, 2) }}</p>
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center space-x-4">
                                @csrf
                                @method('PUT')
                                <label class="text-sm text-gray-700">Quantity:</label>
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock_quantity }}" class="w-20 px-3 py-1 border border-gray-300 rounded-md">
                                <button type="submit" class="text-sm text-blue-600 hover:text-blue-800">Update</button>
                            </form>
                        </div>
                        <div class="flex flex-col items-end justify-between">
                            <p class="text-lg font-bold text-gray-900">₹{{ number_format($item->total, 2) }}</p>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-800">Remove</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 sm:p-6 lg:sticky lg:top-20 shadow-sm">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Order Summary</h2>
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Tax (GST 18%)</span>
                            <span>₹{{ number_format($tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Shipping</span>
                            <span>{{ $shipping > 0 ? '₹' . number_format($shipping, 2) : 'Free' }}</span>
                        </div>
                        <div class="border-t border-gray-300 pt-3 flex justify-between text-lg font-bold text-gray-900">
                            <span>Total</span>
                            <span>₹{{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    <a href="#" class="block w-full bg-black text-white py-3 rounded-md font-medium hover:bg-gray-800 transition text-center">Proceed to Checkout</a>
                    <a href="{{ route('products.listing') }}" class="block w-full text-center text-gray-600 hover:text-gray-900 mt-4">Continue Shopping</a>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-12">
            <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <h2 class="text-2xl font-bold text-gray-900 mt-4">Your cart is empty</h2>
            <p class="text-gray-600 mt-2">Start shopping to add items to your cart</p>
            <a href="{{ route('products.listing') }}" class="inline-block mt-6 bg-black text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800 transition">Continue Shopping</a>
        </div>
        @endif
    </div>
</div>

@endsection

