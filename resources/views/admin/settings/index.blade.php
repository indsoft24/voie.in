@extends('layouts.admin')

@section('title', 'Settings - Admin')
@section('page-title', 'Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- General Settings -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">General Settings</h2>
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
                    <input type="text" name="site_name" value="{{ old('site_name', 'Voie India') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Site Email</label>
                    <input type="email" name="site_email" value="{{ old('site_email', 'info@voieindia.com') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Site Phone</label>
                    <input type="text" name="site_phone" value="{{ old('site_phone', '+91 1234567890') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Site Address</label>
                    <textarea name="site_address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">{{ old('site_address', '7th Floor, Aggarwal Corporate Heights, 702-703, Netaji Subhash Place, Delhi, 110034') }}</textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Site Logo</label>
                    <input type="file" name="site_logo" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-900">
                    <p class="text-xs text-gray-500 mt-1">Upload a new logo to replace the current one</p>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" name="maintenance_mode" value="1" id="maintenance_mode" class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300 rounded">
                    <label for="maintenance_mode" class="ml-2 block text-sm text-gray-700">Enable Maintenance Mode</label>
                </div>
            </div>
            
            <div class="mt-6">
                <button type="submit" class="bg-gray-900 text-white px-6 py-2 rounded-md hover:bg-gray-800 transition">Save Settings</button>
            </div>
        </form>
    </div>
    
    <!-- System Actions -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">System Actions</h2>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                <div>
                    <h3 class="font-medium text-gray-900">Clear Cache</h3>
                    <p class="text-sm text-gray-500">Clear application cache, config cache, and view cache</p>
                </div>
                <form method="POST" action="{{ route('admin.settings.clearCache') }}">
                    @csrf
                    <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded-md hover:bg-gray-800 transition text-sm">Clear Cache</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- System Information -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">System Information</h2>
        <div class="space-y-2">
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">PHP Version</span>
                <span class="text-sm font-medium text-gray-900">{{ PHP_VERSION }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Laravel Version</span>
                <span class="text-sm font-medium text-gray-900">{{ app()->version() }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Server Time</span>
                <span class="text-sm font-medium text-gray-900">{{ now()->format('Y-m-d H:i:s') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

