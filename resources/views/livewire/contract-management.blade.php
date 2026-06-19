<div class="p-6 bg-gray-50 min-h-screen" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 pb-5 border-b border-gray-100 mb-6">
        
        <div class="flex justify-between items-center w-full sm:w-auto">
            <h2 class="text-lg md:text-2xl font-bold text-gray-800 tracking-tight">
                إدارة العقود الإلكترونية
            </h2>

            <form action="{{ route('logout') }}" method="POST" class="sm:hidden block">
                @csrf
                <button type="submit" class="flex items-center gap-1.5 text-xs font-semibold text-red-500 hover:text-red-600 bg-red-50 hover:bg-red-100 px-3 py-2 rounded-xl transition duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                    <span>خروج</span>
                </button>
            </form>
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto">
            
            <a href="{{ route('contracts.create') }}" 
               class="flex-1 sm:flex-initial bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-xl text-center transition-all duration-200 shadow-sm hover:shadow flex items-center justify-center gap-1.5 text-sm focus:ring-4 focus:ring-blue-100 outline-none"
               title="إنشاء عقد جديد">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>إنشاء عقد <span class="hidden xs:inline sm:inline">جديد</span></span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                @csrf
                <button type="submit" class="flex items-center gap-1.5 text-sm font-medium text-gray-600 hover:text-red-600 px-4 py-2.5 rounded-xl hover:bg-red-50 transition-all duration-150 group">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4.5 h-4.5 text-gray-400 group-hover:text-red-500 transition-colors">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                    <span>تسجيل الخروج</span>
                </button>
            </form>

        </div>
    </div>
</div>

        <div class="bg-white p-4 rounded-xl shadow-sm mb-6 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
           
            <div class="w-full">
                <label class="block text-sm font-bold text-gray-700 mb-1.5 antialiased">
                    البحث ب اسم العقد
                </label>
                
                <div class="relative group">
                    
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
            
                    <input 
                        type="text" 
                        wire:model.live="search" 
                        placeholder="اكتب اسم العقد، المنشأة، أو الرقم..." 
                        class="w-full py-3 pr-10 pl-10 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm 
                               transition-all duration-200 ease-in-out text-right
                               placeholder-gray-400 font-medium
                               focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500
                               active:scale-[0.99] text-base md:text-sm"
                    >
            
                    <div wire:loading wire:target="search" class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                </div>
            </div>
           <div class="grid grid-cols-2 gap-3 w-full">
            <div class="w-full">
                <label class="block text-sm font-bold text-gray-700 mb-1.5 antialiased">
                    من تاريخ
                </label>
                <div class="relative group">
                    <input 
                        type="text" 
                        wire:model.live="dateFrom" 
                        placeholder="اختر تاريخ البداية"
                        onfocus="(this.type='date')"
                        onblur="if(!this.value)this.type='text'"
                        class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm 
                               appearance-none text-right transition-all duration-200 pl-10
                               focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500
                               active:scale-[0.99] text-base md:text-sm"
                    >
                    <div wire:loading wire:target="dateFrom" class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="animate-spin h-4 w-4 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <div wire:loading.remove wire:target="dateFrom" class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        
            <div class="w-full">
                <label class="block text-sm font-bold text-gray-700 mb-1.5 antialiased">
                    إلى تاريخ
                </label>
                <div class="relative group">
                    <input 
                        type="text" 
                        wire:model.live="dateTo" 
                        placeholder="اختر تاريخ النهاية"
                        onfocus="(this.type='date')"
                        onblur="if(!this.value)this.type='text'"
                        class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm 
                               appearance-none text-right transition-all duration-200 pl-10
                               focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500
                               active:scale-[0.99] text-base md:text-sm"
                    >
                    <div wire:loading wire:target="dateTo" class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="animate-spin h-4 w-4 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <div wire:loading.remove wire:target="dateTo" class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 group-focus-within:text-blue-500 transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
            
           <div class="w-full min-h-[46px] flex items-center transition-all duration-300">
            @if($search || $dateFrom || $dateTo)
                <button type="button" 
                        wire:click="clearFilters" 
                        class="group w-full py-2.5 px-4 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl
                               border border-red-200/60 shadow-sm transition-all duration-200 ease-in-out 
                               flex items-center justify-center gap-2 text-sm md:text-xs active:scale-[0.98] 
                               focus:outline-none focus:ring-2 focus:ring-red-500/20">
                    
                    <svg class="w-4 h-4 text-red-500 transition-transform duration-200 group-hover:rotate-12" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-14v4m-4-4h4m-5 0h6"></path>
                    </svg>
                    
                    <span>إعادة ضبط الفلاتر</span>
                    
                    <span class="inline-flex items-center justify-center bg-red-200/60 text-red-700 text-[10px] px-1.5 py-0.5 rounded-full font-sans font-medium animate-pulse">
                        !
                    </span>
                </button>
            @else
                <div class="w-full py-2.5 px-4 bg-gray-50/80 text-gray-400 font-medium rounded-xl 
                            border border-gray-100 flex items-center justify-center gap-2 text-xs select-none">
                    <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span>كل العقود معروضة الآن</span>
                </div>
            @endif
        </div>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded-xl overflow-hidden">
            
            <div class="hidden md:block">
                <table class="min-w-full divide-y divide-gray-200 text-right">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">رقم العقد</th>
                            <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">الموضوع</th>
                            <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">الطرف الأول</th>
                            <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">التاريخ</th>
                            <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase text-center">العمليات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($contracts as $contract)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $contract->contract_number }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-blue-600">{{ $contract->subject }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $contract->party_one_name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $contract->contract_date }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-center space-x-2 space-x-reverse">
                                    <a href="{{ route('contracts.show', $contract->id) }}" class="text-green-600 hover:text-green-900">استعراض</a>
                                    <a href="{{ route('contracts.edit', $contract->id) }}" class="text-blue-600 hover:text-blue-900">تعديل</a>
                                    <button onclick="confirm('هل أنت متأكد؟') || event.stopImmediatePropagation()" 
                                            wire:click="deleteContract({{ $contract->id }})" class="text-red-600 hover:text-red-900">حذف</button>
                                    <a href="{{ route('contracts.export', $contract->id) }}" class="text-gray-600 hover:text-black">PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">لا توجد عقود تطابق بحثك.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="block md:hidden divide-y divide-gray-100 pb-32">
                @forelse ($contracts as $index => $contract)
                    <div class="p-4 flex justify-between items-center bg-white hover:bg-gray-50 relative" x-data="{ openMenu: false }">
                        <div>
                            <div class="text-xs text-gray-400 font-mono mb-0.5">رقم العقد: #{{ $contract->contract_number }}</div>
                            <div class="text-sm font-bold text-gray-800">{{ $contract->subject }}</div>
                        </div>
            
                        <div class="relative">
                            <button @click="openMenu = !openMenu" @click.away="openMenu = false" class="p-2 text-gray-500 hover:bg-gray-100 rounded-full transition focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                </svg>
                            </button>
            
                            <div x-show="openMenu" 
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute left-0 w-36 bg-white border border-gray-200 rounded-lg shadow-2xl z-50 text-right py-1 
                                        {{ $index < 3 ? 'top-full mt-1' : 'bottom-full mb-1' }}" 
                                 style="display: none;">
                                
                                <a href="{{ route('contracts.show', $contract->id) }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-100">
                                    🔍 عرض العقد
                                </a>
                                <a href="{{ route('contracts.edit', $contract->id) }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-100">
                                    📝 تعديل البيانات
                                </a>
                                <a href="{{ route('contracts.export', $contract->id) }}" class="block px-4 py-2.5 text-sm text-blue-600 hover:bg-blue-50 border-b border-gray-100">
                                    📄 تصدير ملف PDF
                                </a>
                                <button type="button"
                                        onclick="confirm('هل أنت متأكد؟') || event.stopImmediatePropagation()" 
                                        wire:click="deleteContract({{ $contract->id }})" 
                                        class="w-full text-right block px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                                    🗑️ حذف العقد
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 text-sm">
                        لا توجد عقود تطابق بحثك.
                    </div>
                @endforelse
            </div>
            
            <div class="p-4 bg-gray-50">
                {{ $contracts->links() }}
            </div>
</div>