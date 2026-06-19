@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-8 my-6 px-4" dir="rtl">
     <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-150/85 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5 relative overflow-hidden transition-all duration-300 hover:shadow-md animate-fade-in-up">
    
    <div class="w-full lg:w-auto transform transition-all duration-300 hover:translate-x-[-4px]">
        <h2 class="text-xl font-black text-gray-800 flex items-center gap-2.5">
            <span class="p-2 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shrink-0 shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </span> 
            <span class="tracking-tight">تفاصيل وثيقة العقد</span> 
        </h2>
        <p class="text-xs text-gray-400 font-medium mt-2 flex items-center gap-1.5">
            عرض بيانات وتدقيق العقد رقم: 
            <span class="font-mono font-bold text-blue-600 bg-blue-50 border border-blue-100/60 px-2.5 py-0.5 rounded-lg text-xs tracking-wider inline-block">
                {{ $contract->contract_number }}
            </span>
        </p>
    </div>
    
    <div class="flex flex-row flex-wrap items-center gap-2.5 w-full lg:w-auto overflow-x-auto sm:overflow-visible pb-1 sm:pb-0 scrollbar-none" dir="rtl">
        
        @if(Route::has('contracts.download'))
            <a href="{{ route('contracts.download', $contract->id) }}" 
               target="_blank"
               class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 hover:text-gray-900 font-bold px-4 py-2.5 rounded-xl text-xs transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-xs group whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 group-hover:text-blue-500 group-hover:rotate-12 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>معاينة المستند</span>
            </a>

            <button onclick="printPdfFile(this, '{{ route('contracts.download', $contract->id) }}')"
                    type="button"
                    class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 hover:text-gray-900 font-bold px-4 py-2.5 rounded-xl text-xs transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-xs group whitespace-nowrap relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 group-hover:text-amber-500 transition-all duration-300 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>طباعة فورية</span>
                <span class="spinner hidden absolute inset-0 bg-white/80 rounded-xl flex items-center justify-center">
                    <div class="w-4 h-4 border-2 border-gray-400 border-t-gray-700 rounded-full animate-spin"></div>
                </span>
            </button>
        @endif

        <button onclick="shareContract(this)"
                type="button"
                class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 border border-blue-100 bg-blue-50/40 hover:bg-blue-50 text-blue-700 font-bold px-4 py-2.5 rounded-xl text-xs transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-xs group whitespace-nowrap">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500 group-hover:scale-110 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 10.742l4.632-2.316m0 0a3 3 0 10-4.632-2.316 3 3 0 004.632 2.316zm0 0l-4.632 2.316m0 0a3 3 0 104.632 2.316 3 3 0 00-4.632-2.316z" />
            </svg>
            <span>مشاركة الوثيقة</span>
        </button>

        @if(Route::has('contracts.download'))
            <a href="{{ route('contracts.download', $contract->id) }}?download=1" 
               class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] shadow-sm hover:shadow-md hover:shadow-blue-200 group whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg> 
                <span>تحميل PDF</span>
            </a>
        @endif

        <a href="{{ route('contracts.create') }}"   
           class="flex-1 lg:flex-none inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] shadow-sm hover:shadow-md hover:shadow-emerald-200 group whitespace-nowrap">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:rotate-90 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg> 
            <span>إنشاء عقد جديد</span> 
        </a>
        
    </div>
</div>

    <iframe id="pdfPrintIframe" class="hidden" style="display:none;"></iframe>
    
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

<script>
    // مشاركة ذكية مدعومة بإشعار تفاعلي مدمج دون Alert مزعج
    function shareContract(btn) {
        const contractUrl = "{{ route('contracts.show', $contract->id) }}";
        const originalText = btn.innerHTML;

        if (navigator.share) {
            navigator.share({
                title: "العقد رقم {{ $contract->contract_number }}",
                url: contractUrl
            }).catch(console.error);
        } else {
            navigator.clipboard.writeText(contractUrl).then(() => {
                // ميكرو إنيميشن لتأكيد النسخ للمستخدم بشكل احترافي بداخل الزر نفسه
                btn.classList.remove('text-blue-700', 'bg-blue-50/40');
                btn.classList.add('text-white', 'bg-emerald-600', 'border-emerald-600');
                btn.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    <span>تم نسخ الرابط!</span>
                `;
                setTimeout(() => {
                    btn.classList.add('text-blue-700', 'bg-blue-50/40');
                    btn.classList.remove('text-white', 'bg-emerald-600', 'border-emerald-600');
                    btn.innerHTML = originalText;
                }, 2000);
            });
        }
    }

    // إدارة طباعة الـ PDF مع إظهار مؤشر تحميل (Spinner) داخل الزر لمنع الضغط المتكرر
    function printPdfFile(btn, pdfUrl) {
        const iframe = document.getElementById('pdfPrintIframe');
        if (!iframe) return;
        
        const spinner = btn.querySelector('.spinner');
        if(spinner) spinner.classList.remove('hidden'); // تشغيل مؤشر التحميل البصري

        iframe.src = pdfUrl;
        
        iframe.onload = function() {
            if(spinner) spinner.classList.add('hidden'); // إخفاء مؤشر التحميل فور الجاهزية
            try {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            } catch (e) {
                window.open(pdfUrl, '_blank');
            }
        };
    }
</script>

  <div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-150 w-full overflow-hidden space-y-5">
    
    <h3 class="text-sm md:text-base font-bold text-gray-800 flex items-center gap-2 border-b border-gray-100 pb-3.5">
        <span class="p-2 bg-blue-50/80 text-blue-600 rounded-xl text-xs flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
        </span>
        <span>البيانات الأساسية والمعلومات العامة للعقد</span>
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-stretch">
        
        <div class="md:col-span-3 flex flex-col items-center justify-center p-5 bg-gradient-to-b from-gray-50/60 to-gray-50 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:border-blue-200/80 hover:shadow-inner group">
            @if($contract->p1_logo_path)
                <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 group-hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset('storage/logs/' . basename($contract->p1_logo_path)) }}" class="h-20 w-auto object-contain max-w-full">
                </div>
                <span class="text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-md font-bold mt-3 border border-blue-100/60">شعار معتمد للطرف الأول</span>
            @else
                <div class="flex flex-col items-center text-center space-y-1.5">
                    <div class="p-2.5 bg-gray-100 text-gray-400 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/xl" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375 3.75 0 11-.75 0 .375 3.75 0 01.75 0z" />
                        </svg>
                    </div>
                    <span class="text-[11px] text-gray-400 font-medium italic">لا يوجد شعار للطرف الأول</span>
                </div>
            @endif
        </div>

        <div class="md:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            
            <div class="bg-white border border-gray-150 p-3.5 rounded-xl transition-all duration-300 hover:border-blue-300 hover:shadow-sm flex items-start gap-2.5">
                <span class="text-gray-400 shrink-0 mt-0.5">📄</span>
                <div>
                    <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wide mb-0.5">موضوع وعنوان العقد الرئيسي</span>
                    <span class="text-xs md:text-sm font-extrabold text-gray-800 leading-tight">{{ $contract->subject ?? $contract->contract_title }}</span>
                </div>
            </div>

            <div class="bg-white border border-gray-150 p-3.5 rounded-xl transition-all duration-300 hover:border-blue-300 hover:shadow-sm flex items-start gap-2.5">
                <span class="text-gray-400 shrink-0 mt-0.5">📍</span>
                <div>
                    <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wide mb-0.5">مكان وموقع إبرام العقد</span>
                    <span class="text-xs md:text-sm font-extrabold text-gray-800 leading-tight">مدينة {{ $contract->city }}</span>
                </div>
            </div>

            <div class="bg-white border border-gray-150 p-3.5 rounded-xl transition-all duration-300 hover:border-blue-300 hover:shadow-sm flex items-start gap-2.5">
                <span class="text-gray-400 shrink-0 mt-0.5">📅</span>
                <div>
                    <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wide mb-0.5">تاريخ تحرير وتوقيع الاتفاقية</span>
                    <span class="text-xs md:text-sm font-bold text-gray-800 font-mono tracking-wide">{{ $contract->contract_date }} م</span>
                </div>
            </div>

            <div class="bg-white border border-gray-150 p-3.5 rounded-xl transition-all duration-300 hover:border-blue-300 hover:shadow-sm flex items-start gap-2.5">
                <span class="text-gray-400 shrink-0 mt-0.5">🚀</span>
                <div>
                    <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wide mb-0.5">تاريخ سريان ونفاذ الالتزام</span>
                    <span class="text-xs md:text-sm font-bold text-gray-800 font-mono tracking-wide">{{ $contract->start_date }} م</span>
                </div>
            </div>

        </div>

        <div class="md:col-span-3 flex flex-col items-center justify-center p-5 bg-gradient-to-b from-gray-50/60 to-gray-50 rounded-2xl border border-gray-200/80 transition-all duration-300 hover:border-emerald-200/80 hover:shadow-inner group">
            @if($contract->p2_logo_path)
                <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 group-hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset('storage/logs/' . basename($contract->p2_logo_path)) }}" class="h-20 w-auto object-contain max-w-full">
                </div>
                <span class="text-[10px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-md font-bold mt-3 border border-emerald-100/60">شعار معتمد للطرف الثاني</span>
            @else
                <div class="flex flex-col items-center text-center space-y-1.5">
                    <div class="p-2.5 bg-gray-100 text-gray-400 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375 3.75 0 11-.75 0 .375 3.75 0 01.75 0z" />
                        </svg>
                    </div>
                    <span class="text-[11px] text-gray-400 font-medium italic">لا يوجد شعار للطرف الثاني</span>
                </div>
            @endif
        </div>

    </div>
</div>

   <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch animate-fade-in-up" style="animation-delay: 150ms;">
    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-150 overflow-hidden flex flex-col transition-all duration-300 hover:shadow-md hover:border-blue-200 group">
        <div class="bg-gradient-to-r from-blue-50/80 to-transparent p-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-black text-blue-900 flex items-center gap-2.5">
                <span class="p-2 bg-blue-600 text-white rounded-xl shadow-sm group-hover:scale-105 transition-transform duration-300 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h18M10.5 7.5h.008v.008h-.008V7.5Zm0 3.5h.008v.008h-.008V11Zm0 3.5h.008v.008h-.008V14.5Z" />
                    </svg>
                </span>
                <span>بيانات الطرف الأول (مُصدر العقد)</span>
            </h3>
            <span class="text-[10px] bg-blue-100 text-blue-700 font-bold px-2.5 py-0.5 rounded-full">الطرف الأول</span>
        </div>

        <div class="p-5 flex-1 flex flex-col h-full justify-between space-y-4">
            <div class="space-y-3.5 flex-1">
                <div class="bg-gray-50/60 border border-gray-100 p-3 rounded-xl">
                    <span class="block text-[10px] font-bold text-gray-400 mb-0.5">الاسم الكامل / اسم المنشأة</span>
                    <span class="text-xs sm:text-sm font-extrabold text-gray-800 leading-snug">{{ $contract->party_one_name }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @if($contract->p1_unified_id)
                    <div class="border border-gray-100 p-2.5 rounded-xl bg-white">
                        <span class="block text-[10px] font-bold text-gray-400 mb-0.5">السجل التجاري / الموحد</span>
                        <span class="text-xs font-bold text-gray-700 font-mono tracking-wide">{{ $contract->p1_unified_id }}</span>
                    </div>
                    @endif

                    @if($contract->p1_cr_date)
                    <div class="border border-gray-100 p-2.5 rounded-xl bg-white">
                        <span class="block text-[10px] font-bold text-gray-400 mb-0.5">تاريخ إصدار السجل</span>
                        <span class="text-xs font-bold text-gray-700 font-mono">{{ $contract->p1_cr_date }}</span>
                    </div>
                    @endif
                </div>

                <div class="flex items-center gap-2.5 border-b border-gray-100 pb-3 text-xs">
                    <span class="text-gray-400 bg-gray-50 p-1.5 rounded-lg border border-gray-100">👤</span>
                    <div class="flex-1 flex justify-start items-center">
                        <span class="text-gray-400 font-semibold">الممثل القانوني / :</span>
                        <span class="font-bold text-gray-700">{{ $contract->p1_representative }}</span>
                    </div>
                </div>

                <div class="flex items-start gap-2.5 border-b border-gray-100 pb-3 text-xs">
                    <span class="text-gray-400 bg-gray-50 p-1.5 rounded-lg border border-gray-100 mt-0.5">📍</span>
                    <div class="flex-1">
                        <span class="block text-gray-400 font-semibold mb-0.5">العنوان الوطني المعتمد:</span>
                        <span class="font-bold text-gray-600 text-[11px] leading-relaxed block">{{ $contract->p1_address ?? 'غير مدرج' }}</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] pt-2">
                <div class="flex items-center gap-1.5 text-gray-600 bg-gray-50/50 px-2.5 py-1.5 rounded-lg font-mono border border-gray-100">
                    <span class="text-gray-400 text-xs">📱</span>
                    <span class="font-bold">{{ $contract->p1_phone }}</span>
                </div>
                <div class="flex items-center gap-1.5 text-gray-600 bg-gray-50/50 px-2.5 py-1.5 rounded-lg font-mono truncate border border-gray-100" title="{{ $contract->p1_email }}">
                    <span class="text-gray-400 text-xs">✉️</span>
                    <span class="font-medium text-gray-500 truncate">{{ $contract->p1_email }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-150 overflow-hidden flex flex-col transition-all duration-300 hover:shadow-md hover:border-orange-200 group">
        <div class="bg-gradient-to-r from-orange-50/80 to-transparent p-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-black text-orange-900 flex items-center gap-2.5">
                <span class="p-2 bg-orange-600 text-white rounded-xl shadow-sm group-hover:scale-105 transition-transform duration-300 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </span>
                <span>بيانات الطرف الثاني (الطرف المتعاقد معه)</span>
            </h3>
            <span class="text-[10px] bg-orange-100 text-orange-700 font-bold px-2.5 py-0.5 rounded-full">الطرف الثاني</span>
        </div>

        <div class="p-5 flex-1 flex flex-col h-full justify-between space-y-4">
            <div class="space-y-3.5 flex-1">
                <div class="bg-gray-50/60 border border-gray-100 p-3 rounded-xl">
                    <span class="block text-[10px] font-bold text-gray-400 mb-0.5">الاسم الكامل / اسم المنشأة أو العميل</span>
                    <span class="text-xs sm:text-sm font-extrabold text-gray-800 leading-snug">{{ $contract->party_two_name }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @if($contract->p2_unified_id)
                    <div class="border border-gray-100 p-2.5 rounded-xl bg-white">
                        <span class="block text-[10px] font-bold text-gray-400 mb-0.5">السجل التجاري / الهوية الوطنية</span>
                        <span class="text-xs font-bold text-gray-700 font-mono tracking-wide">{{ $contract->p2_unified_id }}</span>
                    </div>
                    @endif

                    @if($contract->p2_cr_date)
                    <div class="border border-gray-100 p-2.5 rounded-xl bg-white">
                        <span class="block text-[10px] font-bold text-gray-400 mb-0.5">تاريخ إصدار الوثيقة</span>
                        <span class="text-xs font-bold text-gray-700 font-mono">{{ $contract->p2_cr_date }}</span>
                    </div>
                    @endif
                </div>

                <div class="flex items-center gap-2.5 border-b border-gray-100 pb-3 text-xs">
                <span class="text-gray-400 bg-gray-50 p-1.5 rounded-lg border border-gray-100">👤</span>
                <div class="flex-1 flex justify-start items-center gap-2">
                    <span class="text-gray-400 font-semibold">الممثل القانوني /  :</span>
                    <span class="font-bold text-gray-700">{{ $contract->p2_representative }}</span>
                </div>
            </div>

                <div class="flex items-start gap-2.5 border-b border-gray-100 pb-3 text-xs">
                    <span class="text-gray-400 bg-gray-50 p-1.5 rounded-lg border border-gray-100 mt-0.5">📍</span>
                    <div class="flex-1">
                        <span class="block text-gray-400 font-semibold mb-0.5">العنوان الوطني المعتمد:</span>
                        <span class="font-bold text-gray-600 text-[11px] leading-relaxed block">{{ $contract->p2_address ?? 'غير مدرج' }}</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] pt-2">
                <div class="flex items-center gap-1.5 text-gray-600 bg-gray-50/50 px-2.5 py-1.5 rounded-lg font-mono border border-gray-100">
                    <span class="text-gray-400 text-xs">📱</span>
                    <span class="font-bold">{{ $contract->p2_phone }}</span>
                </div>
                <div class="flex items-center gap-1.5 text-gray-600 bg-gray-50/50 px-2.5 py-1.5 rounded-lg font-mono truncate border border-gray-100" title="{{ $contract->p2_email }}">
                    <span class="text-gray-400 text-xs">✉️</span>
                    <span class="font-medium text-gray-500 truncate">{{ $contract->p2_email }}</span>
                </div>
            </div>
        </div>
    </div>

</div>
<div class="bg-white p-5 sm:p-7 rounded-2xl shadow-sm border border-gray-150 w-full space-y-6 relative overflow-hidden transition-all duration-300 hover:shadow-md animate-fade-in-up" 
     wire:key="contract-view-clauses-ux-masterpiece" 
     style="animation-delay: 200ms;">
    
    <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-2 select-none">
        <h3 class="text-base md:text-lg font-black text-gray-800 flex items-center gap-3">
            <span class="p-2 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </span>
            <span class="tracking-tight">بنود وأحكام الاتفاقية الرسمية</span>
        </h3>
        
        <div class="flex items-center gap-2 bg-slate-50 border border-slate-150 px-3 py-1 rounded-xl transition-all duration-300 hover:bg-slate-100">
            <span class="text-[11px] font-bold text-slate-400">إجمالي المواد:</span>
            <span class="text-xs font-black text-blue-700 bg-white border border-slate-200 w-6 h-6 rounded-lg flex items-center justify-center shadow-xs font-mono">
                {{ count($contract->items) }}
            </span>
        </div>
    </div>
    
    <div class="relative space-y-0.5">
        <div class="hidden md:block absolute top-3 right-[18px] bottom-3 w-[2px] bg-slate-100 pointer-events-none z-0"></div>

        @forelse($contract->items as $index => $item)
            @php
                $arabicNumbers = [
                    1 => 'الأول', 2 => 'الثاني', 3 => 'الثالث', 4 => 'الرابع', 5 => 'الخامس',
                    6 => 'السادس', 7 => 'السابع', 8 => 'الثامن', 9 => 'التاسع', 10 => 'العاشر',
                    11 => 'الحادي عشر', 12 => 'الثاني عشر', 13 => 'الثالث عشر', 14 => 'الرابع عشر', 15 => 'الخامس عشر'
                ];
                $currentTerm = $arabicNumbers[$index + 1] ?? ($index + 1);
                
                $title = $item->clause_title ?? $item->item_title ?? null;
                $content = $item->clause_text ?? $item->item_content ?? '';
            @endphp

            <div class="py-5 first:pt-2 last:pb-2 flex flex-col md:flex-row items-start gap-4 md:gap-8 group relative z-10 animate-clause-row" 
                 style="animation-delay: {{ ($index + 1) * 80 }}ms;">
                
                <div class="md:w-36 flex-shrink-0 select-none space-y-1 pt-0.5 relative">
                    <div class="flex items-center gap-3 text-sm font-black text-slate-700 group-hover:text-blue-600 transition-colors duration-300">
                        <span class="hidden md:inline-block w-2.5 h-2.5 rounded-full bg-slate-300 border-2 border-white ring-4 ring-slate-50 group-hover:bg-blue-600 group-hover:ring-blue-50 transition-all duration-300 transform group-hover:scale-110 z-20"></span>
                        <h5 class="tracking-tight bg-slate-50 group-hover:bg-blue-50 px-2.5 py-1 rounded-lg text-xs md:text-sm border border-slate-100 group-hover:border-blue-100 transition-all duration-300">
                            المادة ({{ $index + 1 }})
                        </h5>
                    </div>
                    <p class="text-[11px] text-slate-400 pr-1 md:pr-5 font-bold tracking-wide group-hover:text-slate-500 transition-colors">
                        البند {{ $currentTerm }}
                    </p>
                </div>

                <div class="flex-1 space-y-2.5 w-full bg-transparent group-hover:bg-slate-50/40 p-0 md:group-hover:p-4 rounded-xl transition-all duration-300 border border-transparent md:group-hover:border-slate-100/60">
                    @if(!empty($title))
                        <h4 class="font-black text-slate-800 text-sm md:text-[15px] tracking-tight transition-colors group-hover:text-blue-900 flex items-center gap-1.5">
                            <span class="inline-block w-1 h-3.5 bg-blue-600/40 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                            {{ $title }}
                        </h4>
                    @endif
                    
                    <p class="text-slate-600 text-xs md:text-sm leading-relaxed whitespace-pre-line text-justify pl-2 md:pl-4 antialiased selection:bg-blue-100 selection:text-blue-900">
                        {{ $content }}
                    </p>
                </div>
                
            </div>
        @empty
            <div class="text-center py-12 border-2 border-dashed border-slate-200 rounded-2xl bg-slate-50/40 animate-fade-in-up">
                <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3 shadow-xs">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
                <p class="text-slate-400 font-medium text-xs sm:text-sm">لم يتم تضمين أو إدراج أي بنود رسمية في وثيقة هذا العقد حتى الآن.</p>
            </div>
        @endforelse
    </div>
</div>

    <style>
        @keyframes clauseRowFadeIn {
            from {
                opacity: 0;
                transform: translateY(16px) scale(0.99);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .animate-clause-row {
            opacity: 0;
            animation: clauseRowFadeIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
    
<!-----ملفات الطرفين--------------->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch animate-fade-in-up select-none" style="animation-delay: 250ms;">
    
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-gray-150 shadow-sm flex flex-col justify-between gap-4 transition-all duration-300 hover:shadow-md group/card">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3.5">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-xs transition-transform duration-300 group-hover/card:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </span>
                <div class="space-y-0.5">
                    <h4 class="text-xs sm:text-sm font-black text-gray-800 tracking-tight">مستندات الطرف الأول</h4>
                    <p class="text-[10px] sm:text-[11px] text-gray-400 font-medium">الملفات الرسمية المرفقة بالهوية أو المؤسسة</p>
                </div>
            </div>
            @php
    // تحويل الـ JSON المخزن في قاعدة البيانات إلى مصفوفة مسارات
    $p1Docs = $contract->p1_documents ? json_decode($contract->p1_documents, true) : [];
@endphp
            <span class="text-[11px] bg-blue-50 text-blue-700 font-bold px-2.5 py-1 rounded-full border border-blue-100 font-mono">
                {{ count($p1Docs) }} ملفات
            </span>
        </div>

        <div class="flex-1 flex flex-col gap-2.5 max-h-[280px] overflow-y-auto pr-1 custom-scrollbar">
            @forelse($p1Docs as $index => $filePath)
                @php
                    // استخراج اسم الملف النظيف من المسار المخزن
                    $fName = basename($filePath);
                    // تنظيف الاسم من التوقيت المضاف (الـ Timestamp) ليظهر منسقاً للمستخدم
                    $cleanName = preg_replace('/^\d+_p1_/', '', $fName);
                @endphp
                <div class="group flex items-center justify-between bg-gray-50/70 hover:bg-blue-50/20 border border-gray-200/70 hover:border-blue-200/80 rounded-xl p-3 text-xs transition-all duration-200">
                    <div class="flex items-center gap-3 truncate max-w-[70%]">
                        <span class="p-2 bg-white rounded-xl border border-gray-150 shadow-xs flex-shrink-0 transition-all duration-300 group-hover:scale-105 group-hover:shadow-sm">
                            @if(Str::endsWith(Str::lower($fName), '.pdf'))
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-red-500">
                                    <path d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V10.5H13.5a3.375 3.375 0 0 1-3.375-3.375V1.5H5.625Z" />
                                    <path d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-amber-500">
                                    <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75 .75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.06ZM18.75 9a.75.75 0 0 0 0-1.5h-.008a.75.75 0 0 0 0 1.5h.008Z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </span>
                        <div class="flex flex-col gap-0.5 truncate text-right">
                            <span class="font-bold text-gray-700 truncate" title="{{ $cleanName }}">{{ $cleanName }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-1.5">
                        <a href="{{ Storage::url($filePath) }}" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-white border border-transparent hover:border-gray-200 hover:shadow-xs transition-all duration-200" title="معاينة الملف">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </a>
                        <a href="{{ Storage::url($filePath) }}" download class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-white border border-transparent hover:border-gray-200 hover:shadow-xs transition-all duration-200" title="تحميل الملف">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-10 text-center bg-gray-50/40 border border-dashed border-gray-200 rounded-xl">
                    <span class="text-gray-300 mb-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10.5v6m3-3H9m4.06-7.19-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                        </svg>
                    </span>
                    <span class="text-[11px] font-medium text-gray-400">لا توجد مستندات مرفقة للطرف الأول</span>
                </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-gray-150 shadow-sm flex flex-col justify-between gap-4 transition-all duration-300 hover:shadow-md group/card">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3.5">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shadow-xs transition-transform duration-300 group-hover/card:scale-105">
                    <svg xmlns="http://www.w3.org/2000/xl" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                </span>
                <div class="space-y-0.5">
                    <h4 class="text-xs sm:text-sm font-black text-gray-800 tracking-tight">مستندات الطرف الثاني</h4>
                    <p class="text-[10px] sm:text-[11px] text-gray-400 font-medium">الملفات الرسمية المرفقة بالهوية أو المؤسسة</p>
                </div>
            </div>
            @php
                // تحويل الـ JSON المخزن للطرف الثاني إلى مصفوفة مسارات
                $p2Docs = $contract->p2_documents ? json_decode($contract->p2_documents, true) : [];
            @endphp
            <span class="text-[11px] bg-purple-50 text-purple-700 font-bold px-2.5 py-1 rounded-full border border-purple-100 font-mono">
                {{ count($p2Docs) }} ملفات
            </span>
        </div>

        <div class="flex-1 flex flex-col gap-2.5 max-h-[280px] overflow-y-auto pr-1 custom-scrollbar">
            @forelse($p2Docs as $index => $filePath)
                @php
                    $fName = basename($filePath);
                    $cleanName = preg_replace('/^\d+_p2_/', '', $fName);
                @endphp
                <div class="group flex items-center justify-between bg-gray-50/70 hover:bg-purple-50/20 border border-gray-200/70 hover:border-purple-200/80 rounded-xl p-3 text-xs transition-all duration-200">
                    <div class="flex items-center gap-3 truncate max-w-[70%]">
                        <span class="p-2 bg-white rounded-xl border border-gray-150 shadow-xs flex-shrink-0 transition-all duration-300 group-hover:scale-105 group-hover:shadow-sm">
                            @if(Str::endsWith(Str::lower($fName), '.pdf'))
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-red-500">
                                    <path d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V10.5H13.5a3.375 3.375 0 0 1-3.375-3.375V1.5H5.625Z" />
                                    <path d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-amber-500">
                                    <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75 .75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.06ZM18.75 9a.75.75 0 0 0 0-1.5h-.008a.75.75 0 0 0 0 1.5h.008Z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </span>
                        <div class="flex flex-col gap-0.5 truncate text-right">
                            <span class="font-bold text-gray-700 truncate" title="{{ $cleanName }}">{{ $cleanName }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-1.5">
                        <a href="{{ Storage::url($filePath) }}" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-purple-600 hover:bg-white border border-transparent hover:border-gray-200 hover:shadow-xs transition-all duration-200" title="معاينة الملف">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </a>
                        <a href="{{ Storage::url($filePath) }}" download class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-white border border-transparent hover:border-gray-200 hover:shadow-xs transition-all duration-200" title="تحميل الملف">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-10 text-center bg-gray-50/40 border border-dashed border-gray-200 rounded-xl">
                    <span class="text-gray-300 mb-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10.5v6m3-3H9m4.06-7.19-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                        </svg>
                    </span>
                    <span class="text-[11px] font-medium text-gray-400">لا توجد مستندات مرفقة للطرف الثاني</span>
                </div>
            @endforelse
        </div>
    </div>

</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 20px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
<!---end files code----->
    <div class="space-y-6 animate-fade-in-up" style="animation-delay: 300ms;">
    
    <div class="bg-white p-5 sm:p-7 rounded-2xl shadow-sm border border-gray-150 transition-all duration-300 hover:shadow-md">
        <h3 class="text-base md:text-lg font-black text-gray-800 mb-6 border-b border-gray-100 pb-3 flex items-center gap-2.5">
            <span class="p-2 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 1 1-2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
            </span>
            <span>التواقيع الإلكترونية المعتمدة</span>
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            
            <div class="group flex flex-col items-center">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-xs font-bold text-gray-500">توقيع الطرف الأول</span>
                    @if($contract->party_one_signature)
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                    @endif
                </div>
                <div class="w-full bg-gray-50/70 p-5 rounded-2xl border-2 border-dashed border-gray-200 group-hover:border-blue-400 group-hover:bg-blue-50/10 flex justify-center items-center h-40 transition-all duration-300 relative overflow-hidden">
                    @if($contract->party_one_signature)
                        @if(\Illuminate\Support\Str::startsWith($contract->party_one_signature, 'data:image'))
                            <img src="{{ $contract->party_one_signature }}" class="max-h-full max-w-full object-contain mix-blend-darken transition-transform duration-300 group-hover:scale-102">
                        @else
                            <img src="{{ file_exists(public_path('storage/' . $contract->party_one_signature)) ? asset('storage/' . $contract->party_one_signature) : Storage::url($contract->party_one_signature) }}" class="max-h-full max-w-full object-contain mix-blend-darken transition-transform duration-300 group-hover:scale-102">
                        @endif
                    @else
                        <div class="flex flex-col items-center gap-1.5 opacity-70">
                            <span class="text-xs text-rose-500 font-bold bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-100">في انتظار التوقيع</span>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="group flex flex-col items-center">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-xs font-bold text-gray-500">توقيع الطرف الثاني</span>
                    @if($contract->party_two_signature)
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                    @endif
                </div>
                <div class="w-full bg-gray-50/70 p-5 rounded-2xl border-2 border-dashed border-gray-200 group-hover:border-amber-400 group-hover:bg-amber-50/10 flex justify-center items-center h-40 transition-all duration-300 relative overflow-hidden">
                    @if($contract->party_two_signature)
                        @if(\Illuminate\Support\Str::startsWith($contract->party_two_signature, 'data:image'))
                            <img src="{{ $contract->party_two_signature }}" class="max-h-full max-w-full object-contain mix-blend-darken transition-transform duration-300 group-hover:scale-102">
                        @else
                            <img src="{{ file_exists(public_path('storage/' . $contract->party_two_signature)) ? asset('storage/' . $contract->party_two_signature) : Storage::url($contract->party_two_signature) }}" class="max-h-full max-w-full object-contain mix-blend-darken transition-transform duration-300 group-hover:scale-102">
                        @endif
                    @else
                        <div class="flex flex-col items-center gap-1.5 opacity-70">
                            <span class="text-xs text-rose-500 font-bold bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-100">في انتظار التوقيع</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
    
    <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-4">
        
        @auth
            <a href="{{ route('contracts.index') }}" 
               class="group flex-1 lg:flex-none inline-flex flex-row items-center justify-center gap-2 bg-white hover:bg-gray-50 text-slate-700 border border-slate-200 hover:border-slate-300 font-bold px-5 py-3 rounded-xl text-center text-xs sm:text-sm transition-all duration-200 shadow-xs hover:shadow-sm whitespace-nowrap w-full sm:w-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" 
                     class="w-4 h-4 transform transition-transform duration-200 group-hover:translate-x-1 text-slate-400 group-hover:text-slate-600 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
                <span>الرجوع للمركز الرئيسي</span>
            </a> 
        @endauth
        
        <div class="flex flex-row items-center gap-3 w-full @auth sm:w-auto @else justify-end @endauth">
            
            @auth
                <a href="{{ route('contracts.edit', $contract->id) }}" 
                   class="group flex-1 sm:flex-initial inline-flex flex-row items-center justify-center gap-2 bg-white hover:bg-amber-500 border border-amber-200 hover:border-amber-500 text-amber-600 hover:text-white font-bold px-5 py-3 rounded-xl text-center text-xs sm:text-sm transition-all duration-200 shadow-xs hover:shadow-md whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 shrink-0 transition-transform group-hover:rotate-12">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                    </svg>
                    <span>تعديل مسودة العقد</span>
                </a>
            @endauth
            
           @if(Route::has('contracts.download'))
            <a href="{{ route('contracts.download', $contract->id) }}?download=1" 
               class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] shadow-sm hover:shadow-md hover:shadow-blue-200 group whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg> 
                <span>تصدير العقد PDF</span>
            </a>
        @endif
            
        </div>
    </div>
</div>

<style>
    @keyframes bounceVertical {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(2px); }
    }
    .group:hover .group-hover\:animate-bounce-vertical {
        animation: bounceVertical 0.6s ease-in-out infinite;
    }
</style>
@endsection