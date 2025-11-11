@extends('layouts.app')

@section('title', 'New Bulk Upload - AAR Insurance')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    'aar-blue': '#1863DC',
                    'aar-orange': '#F78930',
                    'aar-dark': '#000000',
                    'aar-gray': {
                        50: '#f9fafb',
                        100: '#f3f4f6',
                        200: '#e5e7eb',
                        300: '#d1d5db',
                        400: '#9ca3af',
                        500: '#6b7280',
                        600: '#4b5563',
                        700: '#374151',
                        800: '#1f2937',
                        900: '#111827'
                    }
                },
                fontFamily: {
                    'poppins': ['Poppins', 'sans-serif']
                }
            }
        }
    }
</script>
@endpush

@section('content')
<!-- Main Container -->
<div class="min-h-screen bg-gradient-to-br from-aar-gray-50 to-white font-poppins">
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <!-- Page Header -->
        <div class="bg-white rounded-2xl shadow-xl border border-aar-gray-100 mb-8 overflow-hidden">
            <div class="bg-gradient-to-r from-aar-blue to-blue-600 px-8 py-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div class="text-white">
                        <div class="flex items-center mb-2">
                            <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <h1 class="text-3xl font-bold">Bulk Claims Upload</h1>
                        </div>
                        <p class="text-blue-100 text-lg">Upload and validate your claims data with supporting documents</p>
                    </div>
                    <a href="{{ route('bulk-uploads.index') }}"
                       class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white/20 hover:bg-white/30 text-white rounded-xl transition-all duration-300 font-semibold backdrop-blur-sm border border-white/20">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Uploads
                    </a>
                </div>
            </div>
        </div>

        <!-- Excel Template Download -->
        <div class="bg-white rounded-2xl shadow-lg border-2 border-aar-orange/20 mb-8 overflow-hidden template-highlight">
            <div class="bg-gradient-to-r from-aar-orange to-orange-500 px-8 py-4">
                <div class="flex items-center text-white">
                    <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                    <h2 class="text-xl font-bold">Excel Template Download</h2>
                </div>
            </div>
            <div class="p-8">
                <div class="grid md:grid-cols-3 gap-8 items-center">
                    <div class="md:col-span-2">
                        <div class="flex items-center mb-4">
                            <span class="text-4xl mr-3">📊</span>
                            <h3 class="text-2xl font-bold text-aar-dark">Get the Official Bulk Claims Template</h3>
                        </div>
                        <p class="text-aar-gray-600 text-lg mb-6 leading-relaxed">
                            Download our comprehensive Excel template with built-in validation, sample data,
                            and detailed instructions. This template ensures your data is properly formatted
                            and reduces upload errors significantly.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <span class="inline-flex items-center px-4 py-2 bg-aar-blue/10 text-aar-blue rounded-full text-sm font-semibold">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Pre-formatted Headers
                            </span>
                            <span class="inline-flex items-center px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Data Validation Rules
                            </span>
                            <span class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Sample Data Included
                            </span>
                            <span class="inline-flex items-center px-4 py-2 bg-aar-orange/10 text-aar-orange rounded-full text-sm font-semibold">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Instructions Sheet
                            </span>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="bg-gradient-to-br from-aar-gray-50 to-white p-6 rounded-2xl border border-aar-gray-200">
                            <a href="{{ route('templates.bulk-claims') }}"
                               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-aar-orange to-orange-500 hover:from-aar-orange/90 hover:to-orange-500/90 text-white font-bold rounded-2xl transition-all duration-300 transform hover:scale-105 hover:shadow-2xl shadow-lg">
                                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z" clip-rule="evenodd"></path>
                                </svg>
                                Download Template
                            </a>
                            <p class="text-aar-gray-500 text-sm mt-4 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                                Always use the latest template
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Instructions -->
        <div class="bg-white rounded-2xl shadow-lg border border-aar-gray-100 mb-8 overflow-hidden">
            <div class="bg-gradient-to-r from-aar-gray-800 to-aar-gray-700 px-8 py-4">
                <div class="flex items-center text-white">
                    <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <h2 class="text-xl font-bold">Upload Instructions</h2>
                </div>
            </div>
            <div class="p-8">
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Archive Requirements -->
                    <div class="bg-gradient-to-br from-aar-blue/5 to-blue-50 p-6 rounded-2xl border border-aar-blue/20">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-aar-blue/10 rounded-xl mr-4">
                                <svg class="w-6 h-6 text-aar-blue" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-aar-blue">Archive File Requirements</h3>
                        </div>
                        <ul class="space-y-3">
                            <li class="flex items-center text-aar-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">ZIP or RAR format</span>
                            </li>
                            <li class="flex items-center text-aar-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Maximum size: 50MB</span>
                            </li>
                            <li class="flex items-center text-aar-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Contains claim-related files (PDF, JPG, PNG, DOC, DOCX)</span>
                            </li>
                            <li class="flex items-center text-aar-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">File names must exactly match Excel template</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Excel Requirements -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-2xl border border-green-200">
                        <div class="flex items-center mb-4">
                            <div class="p-3 bg-green-100 rounded-xl mr-4">
                                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm3 1h6v2H7V5zm8 5v2H5v-2h10zm-8 4v2h6v-2H7z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-green-700">Excel File Requirements</h3>
                        </div>
                        <ul class="space-y-3">
                            <li class="flex items-center text-aar-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Use the downloaded template above</span>
                            </li>
                            <li class="flex items-center text-aar-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Fill all required fields (marked with *)</span>
                            </li>
                            <li class="flex items-center text-aar-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Follow date formats (YYYY-MM-DD)</span>
                            </li>
                            <li class="flex items-center text-aar-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Ensure unique invoice numbers</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Quick Start Guide -->
                <div class="mt-8 bg-gradient-to-r from-aar-gray-50 to-aar-blue/5 p-6 rounded-2xl border border-aar-gray-200">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-aar-orange/10 rounded-xl mr-4">
                            <svg class="w-6 h-6 text-aar-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-aar-dark">Quick Start Guide</h3>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div class="text-center">
                            <div class="relative">
                                <div class="w-16 h-16 bg-gradient-to-r from-aar-blue to-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-3 shadow-lg transform hover:scale-110 transition-all duration-300">
                                    1
                                </div>
                                <div class="absolute -right-4 top-8 hidden md:block">
                                    <svg class="w-8 h-8 text-aar-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10.293 15.707a1 1 0 010-1.414L14.586 10l-4.293-4.293a1 1 0 111.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="font-semibold text-aar-dark">Download Template</p>
                        </div>
                        <div class="text-center">
                            <div class="relative">
                                <div class="w-16 h-16 bg-gradient-to-r from-aar-orange to-orange-500 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-3 shadow-lg transform hover:scale-110 transition-all duration-300">
                                    2
                                </div>
                                <div class="absolute -right-4 top-8 hidden md:block">
                                    <svg class="w-8 h-8 text-aar-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10.293 15.707a1 1 0 010-1.414L14.586 10l-4.293-4.293a1 1 0 111.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="font-semibold text-aar-dark">Fill Claim Data</p>
                        </div>
                        <div class="text-center">
                            <div class="relative">
                                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-3 shadow-lg transform hover:scale-110 transition-all duration-300">
                                    3
                                </div>
                                <div class="absolute -right-4 top-8 hidden md:block">
                                    <svg class="w-8 h-8 text-aar-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10.293 15.707a1 1 0 010-1.414L14.586 10l-4.293-4.293a1 1 0 111.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="font-semibold text-aar-dark">Prepare Archive</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-3 shadow-lg transform hover:scale-110 transition-all duration-300">
                                4
                            </div>
                            <p class="font-semibold text-aar-dark">Upload & Validate</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Form -->
        <div class="bg-white rounded-2xl shadow-lg border border-aar-gray-100 mb-8 overflow-hidden">
            <div class="bg-gradient-to-r from-aar-blue to-blue-600 px-8 py-4">
                <div class="flex items-center text-white">
                    <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <h2 class="text-xl font-bold">Upload Your Files</h2>
                </div>
            </div>
            <div class="p-8">
                <form id="bulkUploadForm" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <!-- Archive File Upload -->
                    <div class="relative">
                        <label class="block text-lg font-bold text-aar-dark mb-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="p-3 bg-gradient-to-r from-aar-blue to-blue-600 rounded-xl mr-4">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-aar-dark">Archive File (ZIP/RAR)</h3>
                                        <p class="text-sm text-aar-gray-600">Upload your compressed file containing claim documents</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
                                    <span class="mr-1">*</span>Required
                                </span>
                            </div>
                        </label>

                        <div class="relative group">
                            <div class="upload-zone modern-archive-zone" id="archiveZone">
                                <div class="upload-content">
                                    <!-- Animated Background Pattern -->
                                    <div class="absolute inset-0 opacity-5">
                                        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;><g fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;><g fill=&quot;%231863DC&quot; fill-opacity=&quot;0.1&quot;><circle cx=&quot;10&quot; cy=&quot;10&quot; r=&quot;2&quot;/></g></g></svg>')"></div>
                                    </div>

                                    <!-- Main Upload Icon -->
                                    <div class="relative z-10">
                                        <div class="w-32 h-32 mx-auto mb-6 relative">
                                            <div class="absolute inset-0 bg-gradient-to-r from-aar-blue/20 to-blue-600/20 rounded-3xl transform rotate-6 group-hover:rotate-12 transition-all duration-500"></div>
                                            <div class="absolute inset-0 bg-gradient-to-r from-aar-blue to-blue-600 rounded-3xl transform -rotate-6 group-hover:-rotate-12 transition-all duration-500 flex items-center justify-center">
                                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                                                </svg>
                                            </div>
                                            <!-- Floating Elements -->
                                            <div class="absolute -top-2 -right-2 w-6 h-6 bg-aar-orange rounded-full animate-bounce delay-1000"></div>
                                            <div class="absolute -bottom-2 -left-2 w-4 h-4 bg-green-500 rounded-full animate-pulse delay-500"></div>
                                        </div>

                                        <div class="text-center space-y-4">
                                            <h3 class="text-2xl font-bold text-aar-dark group-hover:text-aar-blue transition-colors duration-300">
                                                Drop your archive file here
                                            </h3>
                                            <p class="text-aar-gray-600 text-lg">
                                                Drag & drop your ZIP or RAR file, or
                                                <span class="text-aar-blue font-semibold">click to browse</span>
                                            </p>

                                            <!-- File Requirements Badge -->
                                            <div class="inline-flex items-center space-x-6 text-sm text-aar-gray-500 bg-aar-gray-50 px-6 py-3 rounded-full">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-aar-blue" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    ZIP/RAR Only
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-aar-orange" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Max 50MB
                                                </div>
                                            </div>

                                            <button type="button" class="modern-upload-btn archive-btn inline-flex items-center px-8 py-4 text-white font-bold rounded-2xl shadow-lg relative overflow-hidden">
                                                <div class="absolute inset-0 bg-gradient-to-r from-white/10 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300"></div>
                                                <svg class="w-5 h-5 mr-3 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-5l-2-2H5a2 2 0 00-2 2z"></path>
                                                </svg>
                                                <span class="relative z-10">Choose Archive File</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <input type="file" name="files[]" id="archiveFile" accept=".zip,.rar" required class="upload-input">

                                <!-- Success/Error Feedback -->
                                <div class="upload-feedback hidden" id="archiveFeedback"></div>

                                <!-- Upload Progress Indicator -->
                                <div class="absolute inset-0 bg-white/95 backdrop-blur-sm rounded-2xl hidden items-center justify-center" id="archiveProcessing">
                                    <div class="text-center">
                                        <div class="w-16 h-16 border-4 border-aar-blue border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
                                        <p class="text-aar-blue font-semibold">Processing archive...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Excel File Upload -->
                    <div class="relative">
                        <label class="block text-lg font-bold text-aar-dark mb-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="p-3 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl mr-4">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2v1a1 1 0 001 1h1a1 1 0 001-1V3a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zM8 8a1 1 0 012 0v.01a1 1 0 11-2 0V8zm0 2a1 1 0 012 0v.01a1 1 0 11-2 0V10zm0 2a1 1 0 012 0v.01a1 1 0 11-2 0V12z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-aar-dark">Excel File (.xlsx/.xls)</h3>
                                        <p class="text-sm text-aar-gray-600">Upload your claims data spreadsheet using our template</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
                                    <span class="mr-1">*</span>Required
                                </span>
                            </div>
                        </label>

                        <div class="relative group">
                            <div class="upload-zone modern-excel-zone" id="excelZone">
                                <div class="upload-content">
                                    <!-- Animated Background Pattern -->
                                    <div class="absolute inset-0 opacity-5">
                                        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width=&quot;40&quot; height=&quot;40&quot; viewBox=&quot;0 0 40 40&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;><g fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;><g fill=&quot;%2310B981&quot; fill-opacity=&quot;0.1&quot;><rect x=&quot;0&quot; y=&quot;0&quot; width=&quot;4&quot; height=&quot;4&quot;/><rect x=&quot;8&quot; y=&quot;8&quot; width=&quot;4&quot; height=&quot;4&quot;/><rect x=&quot;16&quot; y=&quot;16&quot; width=&quot;4&quot; height=&quot;4&quot;/></g></g></svg>')"></div>
                                    </div>

                                    <!-- Main Upload Icon -->
                                    <div class="relative z-10">
                                        <div class="w-32 h-32 mx-auto mb-6 relative">
                                            <div class="absolute inset-0 bg-gradient-to-r from-green-500/20 to-emerald-500/20 rounded-3xl transform rotate-6 group-hover:rotate-12 transition-all duration-500"></div>
                                            <div class="absolute inset-0 bg-gradient-to-r from-green-500 to-emerald-500 rounded-3xl transform -rotate-6 group-hover:-rotate-12 transition-all duration-500 flex items-center justify-center">
                                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                            <!-- Floating Elements -->
                                            <div class="absolute -top-2 -right-2 w-6 h-6 bg-aar-orange rounded-full animate-bounce delay-1000"></div>
                                            <div class="absolute -bottom-2 -left-2 w-4 h-4 bg-aar-blue rounded-full animate-pulse delay-500"></div>
                                        </div>

                                        <div class="text-center space-y-4">
                                            <h3 class="text-2xl font-bold text-aar-dark group-hover:text-green-600 transition-colors duration-300">
                                                Drop your Excel file here
                                            </h3>
                                            <p class="text-aar-gray-600 text-lg">
                                                Drag & drop your Excel spreadsheet, or
                                                <span class="text-green-600 font-semibold">click to browse</span>
                                            </p>

                                            <!-- Template Reminder -->
                                            <div class="inline-flex items-center space-x-4 text-sm bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-3 rounded-full border border-green-200">
                                                <div class="flex items-center text-green-700">
                                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Use our template above
                                                </div>
                                                <div class="flex items-center text-aar-orange">
                                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Sheet 1 Required
                                                </div>
                                            </div>

                                            <button type="button" class="modern-upload-btn excel-btn inline-flex items-center px-8 py-4 text-white font-bold rounded-2xl shadow-lg relative overflow-hidden">
                                                <div class="absolute inset-0 bg-gradient-to-r from-white/10 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300"></div>
                                                <svg class="w-5 h-5 mr-3 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                <span class="relative z-10">Choose Excel File</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <input type="file" name="files[]" id="excelFile" accept=".xlsx,.xls" required class="upload-input">

                                <!-- Success/Error Feedback -->
                                <div class="upload-feedback hidden" id="excelFeedback"></div>

                                <!-- Upload Progress Indicator -->
                                <div class="absolute inset-0 bg-white/95 backdrop-blur-sm rounded-2xl hidden items-center justify-center" id="excelProcessing">
                                    <div class="text-center">
                                        <div class="w-16 h-16 border-4 border-green-500 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
                                        <p class="text-green-600 font-semibold">Analyzing Excel data...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="hidden bg-gradient-to-br from-aar-gray-50 to-white p-6 rounded-2xl border border-aar-gray-200" id="uploadProgress">
                        <label class="block text-lg font-bold text-aar-dark mb-4">Upload Progress</label>
                        <div class="w-full bg-aar-gray-200 rounded-full h-6 mb-4 overflow-hidden">
                            <div class="bg-gradient-to-r from-aar-blue to-blue-600 h-full rounded-full transition-all duration-300 flex items-center justify-center"
                                 style="width: 0%"
                                 id="progressBar">
                                <span class="text-white font-semibold text-sm" id="progressText">0%</span>
                            </div>
                        </div>
                        <p class="text-aar-gray-600 text-sm" id="progressStatus">Preparing upload...</p>
                    </div>

                    <!-- Submit Section -->
                    <div class="bg-gradient-to-r from-aar-gray-50 to-aar-blue/5 p-6 rounded-2xl border border-aar-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div id="uploadSummary">
                                <p class="text-aar-gray-600">Select both files to continue</p>
                            </div>
                            <button type="submit"
                                    class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-aar-orange to-orange-500 hover:from-aar-orange/90 hover:to-orange-500/90 disabled:from-aar-gray-300 disabled:to-aar-gray-400 disabled:cursor-not-allowed text-white font-bold rounded-2xl transition-all duration-300 transform hover:scale-105 hover:shadow-2xl shadow-lg disabled:transform-none disabled:shadow-none"
                                    id="uploadBtn"
                                    disabled>
                                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Start Upload & Validation
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Processing Status -->
        <div class="bg-white rounded-2xl shadow-lg border border-aar-gray-100 hidden" id="processingStatus">
            <div class="bg-gradient-to-r from-aar-orange to-orange-500 px-8 py-4">
                <div class="flex items-center text-white">
                    <svg class="w-6 h-6 mr-3 animate-spin" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                    </svg>
                    <h2 class="text-xl font-bold">Processing Status</h2>
                </div>
            </div>
            <div class="p-8">
                <div class="flex items-center mb-6">
                    <div class="flex-shrink-0 mr-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-aar-blue to-blue-600 rounded-full flex items-center justify-center animate-pulse">
                            <svg class="w-8 h-8 text-white animate-spin" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-aar-dark mb-2" id="processingTitle">Processing your upload...</h3>
                        <p class="text-aar-gray-600 text-lg" id="processingMessage">This may take a few minutes depending on file size and complexity.</p>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-aar-gray-50 to-aar-blue/5 p-6 rounded-2xl mb-6">
                    <div class="w-full bg-aar-gray-200 rounded-full h-4 overflow-hidden">
                        <div class="bg-gradient-to-r from-aar-blue to-blue-600 h-full rounded-full animate-pulse" style="width: 100%"></div>
                    </div>
                </div>

                <div class="flex items-center justify-center p-4 bg-blue-50 rounded-2xl border border-blue-200">
                    <svg class="w-5 h-5 text-aar-blue mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-aar-blue font-semibold">Please do not close this window while processing is in progress.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* AAR Insurance Modern Upload Zone Styles */
.upload-zone {
    @apply border-2 border-dashed border-aar-gray-300 rounded-2xl p-12 text-center transition-all duration-300 relative bg-gradient-to-br from-aar-gray-50 to-white cursor-pointer;
}

.upload-zone:hover {
    @apply border-aar-blue bg-gradient-to-br from-blue-50 to-aar-blue/5;
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(24, 99, 220, 0.15);
}

.upload-zone.dragover {
    @apply border-aar-blue bg-gradient-to-br from-aar-blue/10 to-blue-100;
    transform: scale(1.02);
    box-shadow: 0 15px 40px rgba(24, 99, 220, 0.25);
}

.upload-zone.has-file {
    @apply border-green-500 bg-gradient-to-br from-green-50 to-emerald-50;
    box-shadow: 0 10px 30px rgba(34, 197, 94, 0.15);
}

.upload-zone.has-error {
    @apply border-red-500 bg-gradient-to-br from-red-50 to-rose-50;
    box-shadow: 0 10px 30px rgba(239, 68, 68, 0.15);
}

/* Modern Archive Zone Specific Styling */
.modern-archive-zone {
    @apply border-2 border-dashed border-aar-blue/30 rounded-3xl p-16 text-center transition-all duration-500 relative bg-gradient-to-br from-aar-blue/5 to-blue-50/50 cursor-pointer min-h-[400px] flex items-center justify-center;
    backdrop-filter: blur(10px);
}

.modern-archive-zone:hover {
    @apply border-aar-blue/60 bg-gradient-to-br from-aar-blue/10 to-blue-100/70;
    transform: translateY(-4px) scale(1.01);
    box-shadow: 0 20px 50px rgba(24, 99, 220, 0.2), 0 0 0 1px rgba(24, 99, 220, 0.1);
}

.modern-archive-zone.dragover {
    @apply border-aar-blue bg-gradient-to-br from-aar-blue/20 to-blue-200/80;
    transform: scale(1.03) translateY(-6px);
    box-shadow: 0 25px 60px rgba(24, 99, 220, 0.3), 0 0 0 2px rgba(24, 99, 220, 0.3);
    animation: dragPulse 1s ease-in-out infinite;
}

.modern-archive-zone.has-file {
    @apply border-green-500/60 bg-gradient-to-br from-green-50 to-emerald-100/70;
    box-shadow: 0 20px 50px rgba(34, 197, 94, 0.2), 0 0 0 1px rgba(34, 197, 94, 0.2);
}

.modern-archive-zone.has-error {
    @apply border-red-500/60 bg-gradient-to-br from-red-50 to-rose-100/70;
    box-shadow: 0 20px 50px rgba(239, 68, 68, 0.2), 0 0 0 1px rgba(239, 68, 68, 0.2);
    animation: errorShake 0.5s ease-in-out;
}

/* Modern Excel Zone Specific Styling */
.modern-excel-zone {
    @apply border-2 border-dashed border-green-500/30 rounded-3xl p-16 text-center transition-all duration-500 relative bg-gradient-to-br from-green-50/80 to-emerald-50/50 cursor-pointer min-h-[400px] flex items-center justify-center;
    backdrop-filter: blur(10px);
}

.modern-excel-zone:hover {
    @apply border-green-500/60 bg-gradient-to-br from-green-100/80 to-emerald-100/70;
    transform: translateY(-4px) scale(1.01);
    box-shadow: 0 20px 50px rgba(34, 197, 94, 0.2), 0 0 0 1px rgba(34, 197, 94, 0.1);
}

.modern-excel-zone.dragover {
    @apply border-green-500 bg-gradient-to-br from-green-200/80 to-emerald-200/80;
    transform: scale(1.03) translateY(-6px);
    box-shadow: 0 25px 60px rgba(34, 197, 94, 0.3), 0 0 0 2px rgba(34, 197, 94, 0.3);
    animation: dragPulse 1s ease-in-out infinite;
}

.modern-excel-zone.has-file {
    @apply border-green-600/60 bg-gradient-to-br from-green-100 to-emerald-200/70;
    box-shadow: 0 20px 50px rgba(34, 197, 94, 0.25), 0 0 0 1px rgba(34, 197, 94, 0.2);
}

.modern-excel-zone.has-error {
    @apply border-red-500/60 bg-gradient-to-br from-red-50 to-rose-100/70;
    box-shadow: 0 20px 50px rgba(239, 68, 68, 0.2), 0 0 0 1px rgba(239, 68, 68, 0.2);
    animation: errorShake 0.5s ease-in-out;
}

.upload-input {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    opacity: 0 !important;
    cursor: pointer !important;
    z-index: 10 !important;
}

/* Modern Drag and Drop Animations */
@keyframes dragPulse {
    0%, 100% {
        box-shadow: 0 25px 60px rgba(24, 99, 220, 0.3), 0 0 0 2px rgba(24, 99, 220, 0.3);
    }
    50% {
        box-shadow: 0 30px 80px rgba(24, 99, 220, 0.4), 0 0 0 4px rgba(24, 99, 220, 0.4);
    }
}

@keyframes errorShake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

@keyframes successGlow {
    0%, 100% {
        box-shadow: 0 20px 50px rgba(34, 197, 94, 0.2), 0 0 0 1px rgba(34, 197, 94, 0.2);
    }
    50% {
        box-shadow: 0 25px 70px rgba(34, 197, 94, 0.3), 0 0 0 2px rgba(34, 197, 94, 0.3);
    }
}

.upload-feedback {
    @apply mt-6 p-6 rounded-2xl text-base font-semibold transition-all duration-300 transform;
}

.upload-feedback.success {
    @apply bg-gradient-to-r from-green-50 to-emerald-50 text-green-800 border-2 border-green-200 flex items-center shadow-lg;
    animation: slideUpFade 0.5s ease-out, successGlow 2s ease-in-out infinite;
}

.upload-feedback.error {
    @apply bg-gradient-to-r from-red-50 to-rose-50 text-red-800 border-2 border-red-200 flex items-center shadow-lg;
    animation: slideUpFade 0.5s ease-out, errorShake 0.5s ease-in-out;
}

.upload-feedback.success::before {
    content: '';
    @apply w-6 h-6 mr-4 bg-green-500 rounded-full flex-shrink-0;
    background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>');
    background-size: 12px;
    background-repeat: no-repeat;
    background-position: center;
}

.upload-feedback.error::before {
    content: '';
    @apply w-6 h-6 mr-4 bg-red-500 rounded-full flex-shrink-0;
    background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>');
    background-size: 12px;
    background-repeat: no-repeat;
    background-position: center;
}

@keyframes slideUpFade {
    0% {
        opacity: 0;
        transform: translateY(20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

/* File Info Badges */
.file-info {
    @apply flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-aar-gray-100 to-aar-gray-50 rounded-full text-sm font-medium border border-aar-gray-200;
}

.file-info svg {
    @apply text-green-600;
}

/* Template Highlight Animation */
.template-highlight {
    animation: templateGlow 3s ease-in-out infinite;
}

@keyframes templateGlow {
    0%, 100% {
        box-shadow: 0 4px 20px rgba(247, 137, 48, 0.15);
        transform: translateY(0);
    }
    50% {
        box-shadow: 0 8px 30px rgba(247, 137, 48, 0.25);
        transform: translateY(-2px);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .upload-zone {
        @apply p-8;
    }

    .upload-zone h3 {
        @apply text-lg;
    }

    .upload-zone p {
        @apply text-sm;
    }
}

/* Enhanced Loading States */
.processing-pulse {
    animation: processingPulse 2s ease-in-out infinite;
}

@keyframes processingPulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

/* AAR Brand Specific Enhancements */
.aar-gradient-text {
    background: linear-gradient(135deg, #1863DC 0%, #F78930 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Hover Effects for Interactive Elements */
.hover-lift {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

/* Progress Bar Enhanced */
.progress-shine {
    position: relative;
    overflow: hidden;
}

.progress-shine::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.4),
        transparent
    );
    animation: shine 2s infinite;
}

@keyframes shine {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Enhanced Focus States for Accessibility */
.upload-zone:focus-within {
    @apply ring-4 ring-aar-blue/20 border-aar-blue;
    outline: none;
}

/* Modern Upload Button Enhancements */
.modern-upload-btn {
    position: relative;
    overflow: hidden;
    cursor: pointer;
    user-select: none;
    background-size: 200% 100%;
    background-position: 0% 50%;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.modern-upload-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.2),
        transparent
    );
    transition: left 0.6s ease;
}

.modern-upload-btn:hover::before {
    left: 100%;
}

.modern-upload-btn:hover {
    background-position: 100% 50%;
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.modern-upload-btn:active {
    transform: translateY(-1px) scale(1.02);
    transition: all 0.1s ease;
}

/* Archive Button Specific */
.archive-btn {
    background: linear-gradient(45deg, #1863DC, #2563eb, #1863DC, #3b82f6);
}

.archive-btn:hover {
    box-shadow:
        0 20px 40px rgba(24, 99, 220, 0.3),
        0 0 0 1px rgba(255, 255, 255, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
}

/* Excel Button Specific */
.excel-btn {
    background: linear-gradient(45deg, #10b981, #059669, #10b981, #34d399);
}

.excel-btn:hover {
    box-shadow:
        0 20px 40px rgba(16, 185, 129, 0.3),
        0 0 0 1px rgba(255, 255, 255, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
}

/* Button Loading State */
.modern-upload-btn.loading {
    pointer-events: none;
    opacity: 0.7;
}

.modern-upload-btn.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid transparent;
    border-top: 2px solid currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Modern Card Shadows */
.aar-card-shadow {
    box-shadow:
        0 1px 3px rgba(0, 0, 0, 0.1),
        0 4px 20px rgba(24, 99, 220, 0.08),
        0 1px 1px rgba(0, 0, 0, 0.05);
}

.aar-card-shadow-lg {
    box-shadow:
        0 4px 6px rgba(0, 0, 0, 0.05),
        0 10px 40px rgba(24, 99, 220, 0.12),
        0 2px 4px rgba(0, 0, 0, 0.08);
}

/* Status Indicators */
.status-indicator {
    @apply inline-flex items-center px-3 py-1 rounded-full text-sm font-medium;
}

.status-pending {
    @apply bg-yellow-100 text-yellow-800;
}

.status-processing {
    @apply bg-blue-100 text-blue-800;
}

.status-success {
    @apply bg-green-100 text-green-800;
}

.status-error {
    @apply bg-red-100 text-red-800;
}
</style>
@endpush

@push('scripts')
<script>
let archiveFile = null;
let excelFile = null;
let isUploading = false;

$(document).ready(function() {
    console.log('=== Document Ready - Initializing File Upload System ===');

    // Set initial state
    archiveFile = null;
    excelFile = null;
    isUploading = false;

    // Initialize upload zones
    setupFileUploads();
    setupFormSubmission();

    // Update initial button state
    updateUploadButton();

    // Debugging information
    console.log('=== Initial State Check ===');
    console.log('Archive zone element:', document.getElementById('archiveZone'));
    console.log('Excel zone element:', document.getElementById('excelZone'));
    console.log('Archive input element:', document.getElementById('archiveFile'));
    console.log('Excel input element:', document.getElementById('excelFile'));

    // Test the zones after a short delay to ensure everything is rendered
    setTimeout(function() {
        console.log('=== Running Post-Load Tests ===');
        if (window.testUploadZones) {
            window.testUploadZones();
        }
    }, 500);

    console.log('=== Initialization Complete ===');
});

function setupFileUploads() {
    console.log('Setting up file uploads...');

    // Archive file upload
    console.log('Setting up Archive file zone...');
    setupFileZone('archiveZone', 'archiveFile', function(file) {
        console.log('Archive file callback triggered:', file.name);
        archiveFile = file;
        validateFile(file, 'archive', function(isValid, message) {
            console.log('Archive validation result:', isValid, message);
            showFileFeedback('archiveFeedback', isValid, message);
            if (isValid) {
                updateUploadZone('archiveZone', file.name, true);
            } else {
                updateUploadZone('archiveZone', file.name, false);
                archiveFile = null;
            }
            updateUploadButton();
        });
    });

    // Excel file upload
    console.log('Setting up Excel file zone...');
    setupFileZone('excelZone', 'excelFile', function(file) {
        console.log('Excel file callback triggered:', file.name, 'Type:', file.type, 'Size:', file.size);
        excelFile = file;
        validateFile(file, 'excel', function(isValid, message) {
            console.log('Excel validation result:', isValid, message);
            showFileFeedback('excelFeedback', isValid, message);
            if (isValid) {
                updateUploadZone('excelZone', file.name, true);
            } else {
                updateUploadZone('excelZone', file.name, false);
                excelFile = null;
            }
            updateUploadButton();
        });
    });
}

function setupFileZone(zoneId, inputId, callback) {
    const zone = document.getElementById(zoneId);
    const input = document.getElementById(inputId);

    console.log('Setting up file zone:', zoneId, 'with input:', inputId);
    console.log('Zone element:', zone);
    console.log('Input element:', input);

    if (!zone || !input) {
        console.error('Failed to find zone or input elements:', { zone, input });
        return;
    }

    // Make sure the input is properly positioned
    input.style.position = 'absolute';
    input.style.top = '0';
    input.style.left = '0';
    input.style.width = '100%';
    input.style.height = '100%';
    input.style.opacity = '0';
    input.style.cursor = 'pointer';
    input.style.zIndex = '10';

    // Direct file input change handler
    input.addEventListener('change', function(e) {
        console.log('=== File Input Change Event ===');
        console.log('Zone ID:', zoneId);
        console.log('Input ID:', inputId);
        console.log('Files selected:', e.target.files.length);
        console.log('File details:', e.target.files[0]);

        if (e.target.files.length > 0) {
            const file = e.target.files[0];
            console.log('Processing file:', file.name, 'Type:', file.type, 'Size:', file.size);
            callback(file);
        } else {
            console.log('No files selected, resetting zone');
            updateUploadZone(zoneId, '', null);
        }
    });

    // Primary click handler for the zone
    zone.addEventListener('click', function(e) {
        console.log('Zone click handler triggered:', zoneId, 'Target:', e.target.tagName);

        if (!isUploading) {
            console.log('Triggering file input click for:', inputId);
            e.preventDefault();
            e.stopPropagation();

            // Reset the input value to allow selecting the same file again
            input.value = '';

            // Trigger file selection
            try {
                input.click();
                console.log('File input click triggered successfully');
            } catch (error) {
                console.error('Error triggering file input click:', error);
            }
        } else {
            console.log('Upload in progress, ignoring click');
        }
    });

    // Drag and drop functionality
    zone.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (!isUploading) {
            zone.classList.add('dragover');
            console.log('Drag over detected for:', zoneId);
        }
    });

    zone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (!zone.contains(e.relatedTarget)) {
            zone.classList.remove('dragover');
            console.log('Drag leave detected for:', zoneId);
        }
    });

    zone.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        zone.classList.remove('dragover');

        console.log('Drop detected for:', zoneId, 'Files:', e.dataTransfer.files.length);

        if (!isUploading && e.dataTransfer.files.length > 0) {
            const file = e.dataTransfer.files[0];
            console.log('Processing dropped file:', file.name);

            // Set the file to the input and trigger callback
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;

            // Trigger callback
            callback(file);
        }
    });

    // Test the input functionality
    console.log('File zone setup complete for:', zoneId);
    console.log('Input accept attribute:', input.accept);
    console.log('Input required:', input.required);
}

function validateFile(file, type, callback) {
    const maxSize = 50 * 1024 * 1024; // 50MB

    // Debug logging
    console.log('Validating file:', {
        name: file.name,
        type: file.type,
        size: file.size,
        expectedType: type
    });

    // Size validation
    if (file.size > maxSize) {
        console.log('File size validation failed:', file.size, 'exceeds', maxSize);
        callback(false, 'File size exceeds 50MB limit');
        return;
    }

    // Type validation
    if (type === 'archive') {
        const validTypes = ['application/zip', 'application/x-zip-compressed', 'application/x-rar-compressed', 'application/vnd.rar'];
        if (!validTypes.includes(file.type) && !file.name.toLowerCase().match(/\.(zip|rar)$/)) {
            console.log('Archive validation failed. MIME type:', file.type, 'File name:', file.name);
            callback(false, 'Only ZIP and RAR files are allowed');
            return;
        }
    } else if (type === 'excel') {
        const fileName = file.name.toLowerCase();
        const hasValidExtension = fileName.endsWith('.xlsx') || fileName.endsWith('.xls');

        console.log('Excel validation details:', {
            fileName: fileName,
            mimeType: file.type,
            hasValidExtension: hasValidExtension
        });

        // Simple extension-based validation (most reliable)
        if (!hasValidExtension) {
            console.log('Excel validation failed. Invalid file extension.');
            callback(false, 'Only Excel files (.xlsx, .xls) are allowed');
            return;
        }

        console.log('Excel file accepted based on valid extension:', fileName);
    }

    console.log('File validation passed for:', file.name);
    callback(true, `${file.name} (${formatFileSize(file.size)})`);
}

function updateUploadZone(zoneId, filename, isValid) {
    const zone = document.getElementById(zoneId);

    // Remove all state classes
    zone.classList.remove('has-file', 'has-error');

    if (filename) {
        if (isValid) {
            zone.classList.add('has-file');
            // Add success animation for modern zones
            if (zone.classList.contains('modern-archive-zone') || zone.classList.contains('modern-excel-zone')) {
                zone.style.animation = 'successGlow 2s ease-in-out 3';
                setTimeout(() => {
                    zone.style.animation = '';
                }, 6000);
            }

            // Update the upload zone content to show file selected
            updateUploadZoneContent(zoneId, filename, true);
        } else {
            zone.classList.add('has-error');
            // Update the upload zone content to show error
            updateUploadZoneContent(zoneId, filename, false);
        }
    } else {
        // Reset to original state
        updateUploadZoneContent(zoneId, '', null);
    }
}

function updateUploadZoneContent(zoneId, filename, isValid) {
    const zone = document.getElementById(zoneId);
    const content = zone.querySelector('.upload-content');

    if (!content) return;

    if (filename) {
        // Show file selected state
        const isArchive = zoneId === 'archiveZone';
        const iconColor = isValid ? (isArchive ? 'aar-blue' : 'green-500') : 'red-500';
        const bgColor = isValid ? (isArchive ? 'from-aar-blue/10 to-blue-100/70' : 'from-green-100 to-emerald-200/70') : 'from-red-50 to-rose-100/70';

        content.innerHTML = `
            <div class="relative z-10">
                <div class="w-24 h-24 mx-auto mb-4 relative">
                    <div class="absolute inset-0 bg-gradient-to-r ${bgColor} rounded-2xl flex items-center justify-center">
                        <svg class="w-12 h-12 text-${iconColor}" fill="currentColor" viewBox="0 0 20 20">
                            ${isValid ?
                                '<path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>' :
                                '<path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>'
                            }
                        </svg>
                    </div>
                </div>
                <div class="text-center">
                    <h3 class="text-xl font-bold text-${isValid ? 'aar-dark' : 'red-600'} mb-2">
                        ${isValid ? 'File Selected!' : 'Invalid File'}
                    </h3>
                    <p class="text-aar-gray-600 text-sm bg-aar-gray-50 px-4 py-2 rounded-full inline-block">
                        ${filename}
                    </p>
                    ${isValid ?
                        '<p class="text-green-600 text-sm mt-2">✓ Ready for upload</p>' :
                        '<p class="text-red-600 text-sm mt-2">Please select a valid file</p>'
                    }
                </div>
            </div>
        `;
    } else {
        // Reset to original content
        resetUploadZoneContent(zoneId);
    }
}

function resetUploadZoneContent(zoneId) {
    const zone = document.getElementById(zoneId);
    const content = zone.querySelector('.upload-content');

    if (!content) return;

    const isArchive = zoneId === 'archiveZone';

    content.innerHTML = `
        <!-- Animated Background Pattern -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,<svg width=&quot;${isArchive ? '60' : '40'}&quot; height=&quot;${isArchive ? '60' : '40'}&quot; viewBox=&quot;0 0 ${isArchive ? '60' : '40'} ${isArchive ? '60' : '40'}&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;><g fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;><g fill=&quot;%23${isArchive ? '1863DC' : '10B981'}&quot; fill-opacity=&quot;0.1&quot;>${isArchive ? '<circle cx=&quot;10&quot; cy=&quot;10&quot; r=&quot;2&quot;/>' : '<rect x=&quot;0&quot; y=&quot;0&quot; width=&quot;4&quot; height=&quot;4&quot;/><rect x=&quot;8&quot; y=&quot;8&quot; width=&quot;4&quot; height=&quot;4&quot;/><rect x=&quot;16&quot; y=&quot;16&quot; width=&quot;4&quot; height=&quot;4&quot;/>'}</g></g></svg>')"></div>
        </div>

        <!-- Main Upload Icon -->
        <div class="relative z-10">
            <div class="w-32 h-32 mx-auto mb-6 relative">
                <div class="absolute inset-0 bg-gradient-to-r from-${isArchive ? 'aar-blue' : 'green-500'}/20 to-${isArchive ? 'blue-600' : 'emerald-500'}/20 rounded-3xl transform rotate-6 group-hover:rotate-12 transition-all duration-500"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-${isArchive ? 'aar-blue to-blue-600' : 'green-500 to-emerald-500'} rounded-3xl transform -rotate-6 group-hover:-rotate-12 transition-all duration-500 flex items-center justify-center">
                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${isArchive ? 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10' : 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'}"></path>
                    </svg>
                </div>
                <!-- Floating Elements -->
                <div class="absolute -top-2 -right-2 w-6 h-6 bg-aar-orange rounded-full animate-bounce delay-1000"></div>
                <div class="absolute -bottom-2 -left-2 w-4 h-4 bg-${isArchive ? 'green-500' : 'aar-blue'} rounded-full animate-pulse delay-500"></div>
            </div>

            <div class="text-center space-y-4">
                <h3 class="text-2xl font-bold text-aar-dark group-hover:text-${isArchive ? 'aar-blue' : 'green-600'} transition-colors duration-300">
                    Drop your ${isArchive ? 'archive' : 'Excel'} file here
                </h3>
                <p class="text-aar-gray-600 text-lg">
                    Drag & drop your ${isArchive ? 'ZIP or RAR' : 'Excel spreadsheet'}, or
                    <span class="text-${isArchive ? 'aar-blue' : 'green-600'} font-semibold">click to browse</span>
                </p>

                <!-- File Requirements/Template Info -->
                <div class="inline-flex items-center space-x-${isArchive ? '6' : '4'} text-sm ${isArchive ? 'text-aar-gray-500 bg-aar-gray-50' : 'bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200'} px-6 py-3 rounded-full">
                    ${isArchive ? `
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-aar-blue" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            ZIP/RAR Only
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-aar-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            Max 50MB
                        </div>
                    ` : `
                        <div class="flex items-center text-green-700">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            Use our template above
                        </div>
                        <div class="flex items-center text-aar-orange">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            Sheet 1 Required
                        </div>
                    `}
                </div>

                <button type="button" class="modern-upload-btn ${isArchive ? 'archive-btn' : 'excel-btn'} inline-flex items-center px-8 py-4 text-white font-bold rounded-2xl shadow-lg relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/10 to-transparent opacity-0 hover:opacity-100 transition-opacity duration-300"></div>
                    <svg class="w-5 h-5 mr-3 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${isArchive ? 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-5l-2-2H5a2 2 0 00-2 2z' : 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'}"></path>
                    </svg>
                    <span class="relative z-10">Choose ${isArchive ? 'Archive' : 'Excel'} File</span>
                </button>
            </div>
        </div>
    `;
}

function showFileFeedback(feedbackId, isValid, message) {
    const feedback = document.getElementById(feedbackId);
    feedback.className = `upload-feedback ${isValid ? 'success' : 'error'}`;
    feedback.classList.remove('hidden');
    feedback.innerHTML = message;
}

function updateUploadButton() {
    const uploadBtn = document.getElementById('uploadBtn');
    const summary = document.getElementById('uploadSummary');

    if (archiveFile && excelFile) {
        uploadBtn.disabled = false;
        summary.innerHTML = `
            <div class="space-y-2">
                <div class="file-info">
                    <svg class="w-4 h-4 text-aar-blue" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-aar-gray-700 font-medium">${archiveFile.name}</span>
                </div>
                <div class="file-info">
                    <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm3 1h6v2H7V5zm8 5v2H5v-2h10zm-8 4v2h6v-2H7z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-aar-gray-700 font-medium">${excelFile.name}</span>
                </div>
            </div>
        `;
    } else {
        uploadBtn.disabled = true;
        const missing = [];
        if (!archiveFile) missing.push('Archive file');
        if (!excelFile) missing.push('Excel file');
        summary.innerHTML = `<p class="text-aar-gray-500">Missing: ${missing.join(', ')}</p>`;
    }
}

function setupFormSubmission() {
    $('#bulkUploadForm').on('submit', function(e) {
        e.preventDefault();

        if (!archiveFile || !excelFile || isUploading) {
            return;
        }

        isUploading = true;
        const formData = new FormData();
        formData.append('files[]', archiveFile);
        formData.append('files[]', excelFile);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        // Show progress
        $('#uploadProgress').removeClass('hidden');
        $('#uploadBtn').prop('disabled', true).html(`
            <svg class="w-6 h-6 mr-3 animate-spin" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
            </svg>
            Uploading...
        `);

        $.ajax({
            url: '{{ route("bulk-uploads.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            xhr: function() {
                const xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function(evt) {
                    if (evt.lengthComputable) {
                        const percentComplete = Math.round((evt.loaded / evt.total) * 100);
                        updateProgress(percentComplete, 'Uploading files...');
                    }
                }, false);
                return xhr;
            }
        })
        .done(function(response) {
            if (response.success) {
                updateProgress(100, 'Upload complete! Starting validation...');

                // Show processing status
                $('#processingStatus').removeClass('hidden');
                $('#processingTitle').text('Validating uploaded files...');
                $('#processingMessage').text('Comparing archive contents with Excel data...');

                // Redirect after a short delay
                setTimeout(function() {
                    if (response.redirect_url) {
                        window.location.href = response.redirect_url;
                    } else {
                        window.location.href = '{{ route("bulk-uploads.index") }}';
                    }
                }, 2000);
            } else {
                handleUploadError(response.errors || ['Upload failed']);
            }
        })
        .fail(function(xhr) {
            const errors = xhr.responseJSON?.errors || ['Upload failed'];
            handleUploadError(errors);
        });
    });
}

function updateProgress(percent, status) {
    $('#progressBar').css('width', percent + '%');
    $('#progressText').text(percent + '%');
    $('#progressStatus').text(status);
}

function handleUploadError(errors) {
    isUploading = false;
    $('#uploadProgress').addClass('hidden');
    $('#uploadBtn').prop('disabled', false).html(`
        <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
        </svg>
        Start Upload & Validation
    `);

    let errorMsg = 'Upload failed:';
    if (Array.isArray(errors)) {
        errorMsg += '<ul class="mt-2 space-y-1">';
        errors.forEach(error => {
            errorMsg += `<li class="flex items-center"><span class="text-red-500 mr-2">•</span>${error}</li>`;
        });
        errorMsg += '</ul>';
    } else {
        errorMsg += ` ${errors}`;
    }

    showAlert(errorMsg, 'error');
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function showAlert(message, type) {
    const bgColor = type === 'error' ? 'bg-red-50' : 'bg-blue-50';
    const textColor = type === 'error' ? 'text-red-800' : 'text-blue-800';
    const borderColor = type === 'error' ? 'border-red-200' : 'border-blue-200';
    const iconColor = type === 'error' ? 'text-red-500' : 'text-blue-500';

    const alertHtml = `
        <div class="mb-6 p-4 ${bgColor} ${textColor} border ${borderColor} rounded-2xl" role="alert">
            <div class="flex items-start">
                <svg class="w-5 h-5 ${iconColor} mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="${type === 'error' ? 'M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z' : 'M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z'}" clip-rule="evenodd"></path>
                </svg>
                <div class="flex-1">
                    ${message}
                </div>
                <button type="button" class="ml-3 ${iconColor} hover:opacity-75 transition-opacity" onclick="this.parentElement.parentElement.remove()">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </div>
    `;

    $('#bulkUploadForm').prepend(alertHtml);
}

// Debug function for testing
window.debugFileSelection = function() {
    console.log('=== Debug File Selection ===');
    console.log('Archive file:', archiveFile);
    console.log('Excel file:', excelFile);
    console.log('Archive zone:', document.getElementById('archiveZone'));
    console.log('Excel zone:', document.getElementById('excelZone'));
    console.log('Archive input:', document.getElementById('archiveFile'));
    console.log('Excel input:', document.getElementById('excelFile'));
    console.log('Excel input files:', document.getElementById('excelFile')?.files);
    console.log('Archive input files:', document.getElementById('archiveFile')?.files);
    updateUploadButton();
};

// Manual trigger for Excel file selection
window.triggerExcelSelection = function() {
    console.log('Manually triggering Excel file selection');
    const input = document.getElementById('excelFile');
    if (input) {
        input.click();
    } else {
        console.error('Excel input not found');
    }
};

// Manual trigger for Archive file selection
window.triggerArchiveSelection = function() {
    console.log('Manually triggering Archive file selection');
    const input = document.getElementById('archiveFile');
    if (input) {
        input.click();
    } else {
        console.error('Archive input not found');
    }
};

// Test file upload zones
window.testUploadZones = function() {
    console.log('=== Testing Upload Zones ===');

    const archiveZone = document.getElementById('archiveZone');
    const archiveInput = document.getElementById('archiveFile');
    const excelZone = document.getElementById('excelZone');
    const excelInput = document.getElementById('excelFile');

    console.log('Archive Zone:', archiveZone ? 'Found' : 'NOT FOUND');
    console.log('Archive Input:', archiveInput ? 'Found' : 'NOT FOUND');
    console.log('Excel Zone:', excelZone ? 'Found' : 'NOT FOUND');
    console.log('Excel Input:', excelInput ? 'Found' : 'NOT FOUND');

    if (archiveInput) {
        console.log('Archive Input Properties:');
        console.log('- Accept:', archiveInput.accept);
        console.log('- Required:', archiveInput.required);
        console.log('- Style display:', archiveInput.style.display);
        console.log('- Style opacity:', archiveInput.style.opacity);
        console.log('- Style position:', archiveInput.style.position);
        console.log('- Current files:', archiveInput.files.length);
    }

    if (excelInput) {
        console.log('Excel Input Properties:');
        console.log('- Accept:', excelInput.accept);
        console.log('- Required:', excelInput.required);
        console.log('- Style display:', excelInput.style.display);
        console.log('- Style opacity:', excelInput.style.opacity);
        console.log('- Style position:', excelInput.style.position);
        console.log('- Current files:', excelInput.files.length);
    }

    console.log('Global Variables:');
    console.log('- archiveFile:', archiveFile);
    console.log('- excelFile:', excelFile);
    console.log('- isUploading:', isUploading);

    console.log('=== Test Complete ===');
};

// Force file validation
window.forceValidateExcel = function(fileName = 'test.xlsx') {
    console.log('Force validating Excel file:', fileName);
    const mockFile = { name: fileName, type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', size: 1024 };
    validateFile(mockFile, 'excel', function(isValid, message) {
        console.log('Validation result:', isValid, message);
    });
};

// Test Excel file selection specifically
window.testExcelSelection = function() {
    console.log('=== Testing Excel File Selection ===');

    const excelInput = document.getElementById('excelFile');
    const excelZone = document.getElementById('excelZone');

    if (!excelInput || !excelZone) {
        console.error('Excel elements not found!');
        return;
    }

    console.log('Excel input current state:');
    console.log('- Files:', excelInput.files.length);
    console.log('- Accept:', excelInput.accept);
    console.log('- Value:', excelInput.value);
    console.log('- Disabled:', excelInput.disabled);
    console.log('- Style display:', excelInput.style.display);

    // Test direct click
    console.log('Testing direct input click...');
    excelInput.click();
};

// Monitor file dialog cancel events
window.monitorExcelDialog = function() {
    const excelInput = document.getElementById('excelFile');
    if (!excelInput) return;

    console.log('Monitoring Excel dialog events...');

    excelInput.addEventListener('focus', function() {
        console.log('Excel input focused - dialog likely opened');
    });

    excelInput.addEventListener('blur', function() {
        console.log('Excel input blurred - dialog likely closed');
        setTimeout(() => {
            console.log('Files after dialog close:', excelInput.files.length);
        }, 100);
    });
};
</script>
@endpush