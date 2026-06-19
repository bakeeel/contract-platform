<div class="space-y-8" dir="rtl">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all duration-300">
        <h3 class="text-lg font-bold text-gray-800 mb-5 border-b border-gray-100 pb-3 flex items-center gap-2 antialiased">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"></path>
            </svg>
            <span>البيانات الأساسية للعقد</span>
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">رقم العقد</label>
                <input type="text" value="{{ $contract_number }}" disabled class="w-full p-3 bg-gray-50/80 border border-gray-200 text-gray-400 rounded-xl shadow-inner cursor-not-allowed text-base md:text-sm">
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">نوع العقد</label>
                <input type="text" wire:model="subject" placeholder="اكتب موضوع العقد الرئيسي..." class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                @error('subject') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">المدينة</label>
                <input type="text" wire:model="city" placeholder="مثال: الرياض، جدة..." class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                @error('city') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
            </div>
            
            <div class="md:col-span-1">
                <label class="block text-xs font-bold text-gray-700 mb-1.5">الشعار (مؤسسة / شركة)</label>
                <div class="flex items-center gap-4 border border-gray-300 rounded-xl p-2.5 bg-white shadow-sm transition-all focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-500">
                    <input type="file" wire:model="logo" id="logo_upload" class="hidden">
                    <label for="logo_upload" class="cursor-pointer bg-gray-50 hover:bg-gray-100 text-gray-770 text-xs font-bold px-4 py-2.5 rounded-lg border border-gray-300 shadow-sm transition shrink-0 active:scale-[0.98]">
                        اختر صورة الشعار
                    </label>

                    <div class="flex-1 flex justify-end items-center min-h-[48px]">
                        <div wire:loading wire:target="logo" class="flex items-center gap-2 text-xs text-blue-600 font-medium">
                            <svg class="animate-spin h-4 w-4 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>جاري المعاينة...</span>
                        </div>

                        <div wire:loading.remove wire:target="logo">
                            @if ($logo && is_object($logo))
                                <div class="text-center flex flex-col items-center">
                                    <img src="{{ $logo->temporaryUrl() }}" class="h-10 w-auto object-contain rounded-lg border p-1 bg-gray-50 max-w-[80px]">
                                    <span class="block text-[9px] text-green-600 font-bold mt-0.5">معاينة الشعار</span>
                                </div>
                            @elseif ($existing_logo)
                                <div class="text-center flex flex-col items-center">
                                    <img src="{{ asset('storage/logs/' . basename($existing_logo)) }}" class="h-10 w-auto object-contain rounded-lg border p-1 bg-gray-50 max-w-[80px]">
                                    <span class="block text-[9px] text-gray-400 font-medium mt-0.5">الشعار الحالي</span>
                                </div>
                            @else
                                <span class="text-xs text-gray-400 italic select-none">لا يوجد شعار مضاف</span>
                            @endif
                        </div>
                    </div>
                </div>
                @error('logo') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ التحرير</label>
                <div class="relative">
                    <input type="text" wire:model="contract_date" placeholder="اختر تاريخ تحرير العقد" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm text-right transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
                @error('contract_date') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ سريان العقد</label>
                <div class="relative">
                    <input type="text" wire:model="start_date" placeholder="اختر تاريخ بدء السريان" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm text-right transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
                @error('start_date') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all duration-300 border-r-4 border-r-blue-600">
            <h3 class="text-lg font-bold text-blue-700 mb-5 border-b border-gray-100 pb-3 flex items-center gap-2 antialiased">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <span>بيانات الطرف الأول</span>
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">اسم الطرف الأول (الشركة/المؤسسة)</label>
                    <input type="text" wire:model="party_one_name" placeholder="اكتب الاسم الرسمي للمنشأة..." class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                    @error('party_one_name') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">السجل التجاري / الرقم الموحد</label>
                        <input type="text" wire:model="p1_unified_id" placeholder="700xxxxxx أو 1010xxxxxx" class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                        @error('p1_unified_id') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ السجل التجاري</label>
                        <div class="relative">
                            <input type="text" wire:model="p1_cr_date" placeholder="هجري أو ميلادي" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm text-right transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                        @error('p1_cr_date') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">الممثل القانوني / المفوض</label>
                    <input type="text" wire:model="p1_representative" placeholder="اسم الشخص المفوض بالتوقيع..." class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                    @error('p1_representative') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">العنوان الوطني الحالي</label>
                    <input type="text" wire:model="p1_address" placeholder="اسم المبنى، اسم الشارع، الحي، الرمز البريدي..." class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                    @error('p1_address') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">رقم الجوال</label>
                        <input type="text" wire:model="p1_phone" placeholder="05xxxxxxxx" class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-left dir-ltr text-base md:text-sm">
                        @error('p1_phone') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">البريد الإلكتروني</label>
                        <input type="email" wire:model="p1_email" placeholder="name@company.com" class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-left dir-ltr text-base md:text-sm">
                        @error('p1_email') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 transition-all duration-300 border-r-4 border-r-orange-500">
            <h3 class="text-lg font-bold text-orange-700 mb-5 border-b border-gray-100 pb-3 flex items-center gap-2 antialiased">
                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span>بيانات الطرف الثاني</span>
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">اسم الطرف الثاني (المؤسسة/العميل)</label>
                    <input type="text" wire:model="party_two_name" placeholder="اكتب اسم العميل أو مؤسسة الطرف الثاني..." class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                    @error('party_two_name') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">السجل التجاري / الهوية الوطنية</label>
                        <input type="text" wire:model="p2_unified_id" placeholder="سجل تجاري أو هوية وطنية..." class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                        @error('p2_unified_id') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ السجل / الهوية</label>
                        <div class="relative">
                            <input type="text" wire:model="p2_cr_date" placeholder="هجري أو ميلادي" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm text-right transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                        @error('p2_cr_date') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">الممثل القانوني / المفوض الثاني</label>
                    <input type="text" wire:model="p2_representative" placeholder="اسم الشخص المفوض عن الطرف الثاني..." class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                    @error('p2_representative') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">العنوان الوطني للطرف الثاني</label>
                    <input type="text" wire:model="p2_address" placeholder="العنوان الوطني الخاص بالطرف الثاني بالكامل..." class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-base md:text-sm">
                    @error('p2_address') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">رقم الجوال</label>
                        <input type="text" wire:model="p2_phone" placeholder="05xxxxxxxx" class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-left dir-ltr text-base md:text-sm">
                        @error('p2_phone') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">البريد الإلكتروني</label>
                        <input type="email" wire:model="p2_email" placeholder="client@domain.com" class="w-full p-3 bg-white text-gray-800 border border-gray-300 rounded-xl shadow-sm transition focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-left dir-ltr text-base md:text-sm">
                        @error('p2_email') <span class="text-red-500 text-xs mt-1.5 block font-medium animate-pulse">⚠️ {{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-add new item--->
<div class="bg-white p-4 md:p-6 rounded-2xl shadow-md border border-gray-100 w-full overflow-hidden space-y-6" wire:key="legal-clauses-management-wrapper-v6">
    
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-gray-100 pb-4">
        <div class="text-center sm:text-right">
            <h3 class="text-base md:text-lg font-bold text-gray-800 flex items-center justify-center sm:justify-start gap-2">
                <span class="p-2 bg-blue-50 text-blue-600 rounded-xl text-sm">📝</span>
                <span>شروط وبنود الاتفاقية القانونية</span>
            </h3>
            <p class="text-xs text-gray-400 mt-1">قم بإدارة وتنسيق البنود والالتزامات القانونية الخاصة بالاتفاقية بسلاسة</p>
        </div>
        
        <button type="button" 
                wire:click="addItem" 
                class="w-full sm:w-fit justify-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-xs md:text-sm transition-all duration-200 shadow-sm hover:shadow-md flex items-center gap-1.5 mx-auto sm:mx-0 active:scale-[0.98]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            إضافة بند جديد
        </button>
    </div>

    <div class="space-y-4">
        @foreach($items as $index => $item)
            @php
                $arabicNumbers = [
                    1 => 'الأول', 2 => 'الثاني', 3 => 'الثالث', 4 => 'الرابع', 5 => 'الخامس',
                    6 => 'السادس', 7 => 'السابع', 8 => 'الثامن', 9 => 'التاسع', 10 => 'العاشر',
                    11 => 'الحادي عشر', 12 => 'الثاني عشر', 13 => 'الثالث عشر', 14 => 'الرابع عشر', 15 => 'الخامس عشر'
                ];
                $currentTerm = $arabicNumbers[$index + 1] ?? ($index + 1);
            @endphp

            <div class="group border border-gray-200 rounded-2xl bg-white transition-all duration-200 hover:border-blue-200 hover:shadow-md overflow-hidden flex flex-col md:flex-row" 
                 wire:key="clause-item-row-{{ $index }}"
                 x-data="{ 
                    insertFormat(type) {
                        const textarea = $refs.contentField;
                        const start = textarea.selectionStart;
                        const end = textarea.selectionEnd;
                        const text = textarea.value;
                        const selectedText = text.substring(start, end);
                        
                        let replacement = '';
                        
                        if (type === 'bullet') {
                            replacement = selectedText ? selectedText.split('\n').map(line => '• ' + line).join('\n') : '• ';
                        } else if (type === 'number') {
                            replacement = selectedText ? selectedText.split('\n').map((line, i) => (i + 1) + '. ' + line).join('\n') : '1. ';
                        } else if (type === 'clear') {
                            replacement = selectedText ? selectedText.split('\n').map(line => line.replace(/^([•\s]|\d+\.\s*)/, '')).join('\n') : '';
                            
                            if (!selectedText) {
                                textarea.value = text.split('\n').map(line => line.replace(/^([•\s]|\d+\.\s*)/, '')).join('\n');
                                textarea.dispatchEvent(new Event('input'));
                                textarea.focus();
                                return;
                            }
                        }
                        
                        textarea.value = text.substring(0, start) + replacement + text.substring(end);
                        textarea.dispatchEvent(new Event('input'));
                        textarea.focus();
                        const newCursorPos = start + replacement.length;
                        textarea.setSelectionRange(newCursorPos, newCursorPos);
                    }
                 }">
                
                <div class="bg-gray-50/80 md:w-16 flex md:flex-col items-center justify-between md:justify-start p-3 border-b md:border-b-0 md:border-l border-gray-100 gap-2 select-none">
                    
                    <div class="w-8 h-8 rounded-full bg-white border border-gray-200 text-gray-600 flex items-center justify-center font-bold text-sm shadow-sm group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 transition-all duration-200">
                        {{ $index + 1 }}
                    </div>
                    
                    <div class="flex md:flex-col items-center gap-1">
                        @if($index > 0)
                            <button type="button" 
                                    wire:click="moveUp({{ $index }})" 
                                    class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" 
                                    title="تحريك للأعلى">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                                </svg>
                            </button>
                        @endif

                        @if($index < count($items) - 1)
                            <button type="button" 
                                    wire:click="moveDown({{ $index }})" 
                                    class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" 
                                    title="تحريك للأسفل">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        @endif

                        <span class="hidden md:block w-6 h-[1px] bg-gray-200/60 my-1"></span>

                        <button type="button" 
                                wire:click="removeItem({{ $index }})" 
                                class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all group/btn flex items-center justify-center" 
                                title="حذف هذا البند">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover/btn:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>

                </div>

                <div class="p-5 flex-1 grid grid-cols-1 md:grid-cols-4 gap-4 items-start">
                    
                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold mb-1.5 transition-colors @error('items.'.$index.'.clause_title') text-red-500 @else text-gray-400 @enderror">
                            عنوان البند {{ $index + 1 }} @error('items.'.$index.'.clause_title') <span class="text-[10px] font-semibold text-red-400">(مطلوب)</span> @enderror
                        </label>
                        
                        <div class="flex flex-col gap-1.5 border-b pb-1 focus-within:border-blue-500 transition-all @error('items.'.$index.'.clause_title') border-red-300 @else border-gray-100 @enderror">
                            <span class="text-sm font-bold text-blue-700 select-none bg-blue-50 px-2 py-0.5 rounded-md border border-blue-100 w-fit">
                                البند {{ $currentTerm }} :
                            </span>
                    
                            <input type="text" 
                                   wire:model.blur="items.{{ $index }}.clause_title" 
                                   class="w-full p-1 bg-transparent font-bold transition-all focus:outline-none focus:ring-0 border-none text-sm text-gray-700 placeholder-gray-300" 
                                   placeholder="عنوان مخصص (اختياري)">
                        </div>
                    </div>
                    
                    <div class="md:col-span-3 space-y-1.5">
                        <div class="flex justify-between items-center">
                            <label class="block text-xs font-bold transition-colors @error('items.'.$index.'.clause_text') text-red-500 @else text-gray-400 @enderror">
                                نص ومضمون البند القانوني @error('items.'.$index.'.clause_text') <span class="text-[10px] text-red-400 font-semibold">(مطلوب)</span> @enderror
                            </label>
                            
                            <div class="flex items-center gap-1 bg-gray-100/80 p-1 rounded-lg border border-gray-200/50 shadow-sm select-none">
                                <button type="button" @click="insertFormat('bullet')" class="p-1 hover:bg-white text-gray-600 rounded-md transition-all flex items-center justify-center" title="قائمة منقطة (•)">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16M4 6h.01M4 12h.01M4 18h.01" />
                                    </svg>
                                </button>
                                
                                <button type="button" @click="insertFormat('number')" class="p-1 hover:bg-white text-gray-600 rounded-md transition-all flex items-center justify-center" title="قائمة رقمية (1.)">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 6h13M7 12h13M7 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                    </svg>
                                </button>
                    
                                <span class="w-[1px] h-3 bg-gray-300 block mx-0.5"></span>
                    
                                <button type="button" @click="insertFormat('clear')" class="p-1 hover:bg-red-50 text-gray-500 hover:text-red-600 rounded-md transition-all flex items-center justify-center" title="إلغاء التنسيق والترقيم">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16M10 11l4 4m0-4l-4 4" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    
                        <textarea x-ref="contentField" 
                                  wire:model.blur="items.{{ $index }}.clause_text" 
                                  rows="3" 
                                  placeholder="اكتب نص ومضمون هذا البند القانوني بالتفصيل والتزامات الطرفين..." 
                                  class="w-full p-3 border rounded-xl text-sm transition-all focus:outline-none resize-y min-h-[85px] leading-relaxed
                                  @error('items.'.$index.'.clause_text') border-red-300 bg-red-50/10 focus:ring-2 focus:ring-red-100 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-blue-50/50 focus:border-blue-400 @enderror"></textarea>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
</div>
<!--end new item-->

    <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200/80 shadow-inner flex flex-col-reverse sm:flex-row justify-between items-center gap-4">
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
            <button type="button" wire:click="save" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold px-7 py-3 rounded-xl shadow-md shadow-blue-500/10 transition-all duration-150 flex items-center justify-center gap-2 active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                <span>حفظ التعديلات</span>
            </button>

            <a href="{{ route('contracts.index') }}" class="w-full sm:w-auto bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-bold px-7 py-3 rounded-xl text-center transition-all duration-150 flex items-center justify-center gap-2 active:scale-[0.98]">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>إلغاء والرجوع</span>
            </a>
        </div>

        <div class="w-full sm:w-auto">
            <button type="button" 
                    wire:click="deleteContract" 
                    wire:confirm="تنبيه نظام العقود: هل أنت متأكد من حذف هذا العقد وكامل بيانات الأطراف والبنود المرتبطة به نهائياً؟" 
                    class="w-full sm:w-auto bg-red-50 hover:bg-red-100 text-red-600 border border-red-200/60 font-bold px-6 py-3 rounded-xl shadow-sm transition-all duration-150 flex items-center justify-center gap-2 active:scale-[0.98]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <span>حذف العقد نهائياً</span>
            </button>
        </div>
    </div>
    
</div>