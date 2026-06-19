@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 bg-gray-50 min-h-screen" dir="rtl">
    <div class="max-w-7xl mx-auto">
        
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-xs border border-gray-100 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 animate-duration-1000" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 15H16.5m0 0h5m-5 0V9.5" />
                    </svg>
                    <span class="tracking-tight">تعديل العقد وبنود الاتفاقية</span>
                </h2>
                
                <p class="text-xs sm:text-sm text-gray-500 mt-1.5 flex flex-wrap items-center gap-1.5">
                    <span>تحديث بيانات الطرفين وبنود السجل التجاري للعقد رقم:</span>
                    <span class="font-mono font-bold text-blue-700 bg-blue-50/80 border border-blue-100 px-2 py-0.5 rounded-md text-xs sm:text-sm inline-block">
                        {{ $contract->contract_number }}
                    </span>
                </p>
            </div>
            
            <a href="{{ route('contracts.index') }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-xl transition-all text-sm font-semibold border border-gray-200 shadow-xs hover:shadow-sm group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 group-hover:text-gray-600 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" class="hidden" /> <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>العودة لصفحة الإدارة</span>
            </a>
    
    </div>

        @if (session()->has('success'))
            <div class="mb-6 p-4 bg-green-50 border-r-4 border-green-500 text-green-800 rounded-lg shadow-sm flex items-center gap-2 text-sm font-medium animate-pulse">
                <span>✅</span> {{ session('success') }}
            </div>
        @endif

        <div>
            @livewire('contract-edit', ['contract' => $contract])
        </div>

    </div>
</div>