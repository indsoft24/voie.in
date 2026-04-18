@extends('layouts.admin')

@section('title', 'Order Details - Voie Admin')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <!-- Header -->
        <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Order Details</h1>
                <p class="text-sm text-gray-600 mt-1">Order #{{ $order->order_number }}</p>
            </div>
            <div class="mt-4 sm:mt-0 flex gap-3">
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Orders
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Order Items</h2>
                    </div>
                    <div class="p-4 sm:p-6">
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                            <div class="flex items-start space-x-4 pb-4 border-b border-gray-200 last:border-0 last:pb-0">
                                @if($item->product && $item->product->primaryImage)
                                <img src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}" alt="{{ $item->product_name }}" class="w-20 h-20 object-cover rounded-lg">
                                @else
                                <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900">{{ $item->product_name }}</h3>
                                    @if($item->product_sku)
                                    <p class="text-sm text-gray-500 mt-1">SKU: {{ $item->product_sku }}</p>
                                    @endif
                                    <div class="mt-2 flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Qty: {{ $item->quantity }}</span>
                                        <span class="text-sm font-medium text-gray-900">₹{{ number_format($item->total, 2) }}</span>
                                    </div>
                                    <p class="text-sm text-gray-500 mt-1">₹{{ number_format($item->price, 2) }} each</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Shipping Address</h2>
                    </div>
                    <div class="p-4 sm:p-6">
                        <div class="text-sm text-gray-700">
                            <p class="font-medium">{{ $order->first_name }} {{ $order->last_name }}</p>
                            @if($order->address_line_1)
                            <p class="mt-1">{{ $order->address_line_1 }}</p>
                            @endif
                            @if($order->address_line_2)
                            <p>{{ $order->address_line_2 }}</p>
                            @endif
                            @if($order->city || $order->state || $order->postal_code)
                            <p class="mt-1">
                                @if($order->city){{ $order->city }}, @endif
                                @if($order->state){{ $order->state }} @endif
                                @if($order->postal_code){{ $order->postal_code }}@endif
                            </p>
                            @endif
                            @if($order->country)
                            <p>{{ $order->country }}</p>
                            @endif
                            @if($order->phone)
                            <p class="mt-2">
                                <span class="font-medium">Phone:</span> {{ $order->phone }}
                            </p>
                            @endif
                            @if($order->email)
                            <p>
                                <span class="font-medium">Email:</span> {{ $order->email }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Order Summary -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Order Summary</h2>
                    </div>
                    <div class="p-4 sm:p-6 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="text-gray-900">₹{{ number_format($order->subtotal ?? $order->total, 2) }}</span>
                        </div>
                        @if($order->tax && $order->tax > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax</span>
                            <span class="text-gray-900">₹{{ number_format($order->tax, 2) }}</span>
                        </div>
                        @endif
                        @if($order->shipping && $order->shipping > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span class="text-gray-900">₹{{ number_format($order->shipping, 2) }}</span>
                        </div>
                        @endif
                        @if($order->discount && $order->discount > 0)
                        <div class="flex justify-between text-sm text-green-600">
                            <span>Discount</span>
                            <span>-₹{{ number_format($order->discount, 2) }}</span>
                        </div>
                        @endif
                        <div class="border-t border-gray-200 pt-3 flex justify-between">
                            <span class="font-semibold text-gray-900">Total</span>
                            <span class="font-semibold text-gray-900">₹{{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Order Status -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Update Status</h2>
                    </div>
                    <div class="p-4 sm:p-6">
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Order Status</label>
                                <select name="status" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
                                <select name="payment_status" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                                    <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                Update Status
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Order Information -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Order Information</h2>
                    </div>
                    <div class="p-4 sm:p-6 space-y-3 text-sm">
                        <div>
                            <span class="text-gray-600">Order Date:</span>
                            <span class="text-gray-900 ml-2">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                        @if($order->payment_method)
                        <div>
                            <span class="text-gray-600">Payment Method:</span>
                            <span class="text-gray-900 ml-2">{{ ucfirst($order->payment_method) }}</span>
                        </div>
                        @endif
                        @if($order->user)
                        <div>
                            <span class="text-gray-600">Customer:</span>
                            <span class="text-gray-900 ml-2">{{ $order->user->name }}</span>
                        </div>
                        @endif
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'processing' => 'bg-blue-100 text-blue-800',
                                'shipped' => 'bg-purple-100 text-purple-800',
                                'delivered' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                            ];
                            $color = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <div>
                            <span class="text-gray-600">Status:</span>
                            <span class="ml-2 px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        @php
                            $paymentColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'paid' => 'bg-green-100 text-green-800',
                                'failed' => 'bg-red-100 text-red-800',
                                'refunded' => 'bg-gray-100 text-gray-800',
                            ];
                            $paymentColor = $paymentColors[$order->payment_status] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <div>
                            <span class="text-gray-600">Payment:</span>
                            <span class="ml-2 px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $paymentColor }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($order->notes)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Notes</h2>
                    </div>
                    <div class="p-4 sm:p-6">
                        <p class="text-sm text-gray-700">{{ $order->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

