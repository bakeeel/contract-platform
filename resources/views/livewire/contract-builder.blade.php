<!--<meta name="viewport" content="width=device-width, initial-scale=1.0">-->

<div class="max-w-6xl mx-auto space-y-8 mt-10 px-4 overflow-x-hidden" dir="rtl">
 <div class="text-center mb-10 relative">
    <div class="absolute inset-x-0 -top-10 -z-10 flex justify-center overflow-hidden pointer-events-none">
        <div class="w-[400px] h-[150px] bg-blue-500/5 blur-[80px] rounded-full"></div>
    </div>

    <h1 class="text-2xl md:text-3xl font-black text-blue-950 mb-2.5 tracking-tight transition-colors duration-300 hover:text-blue-900 select-none">
        منصة صياغة العقود القانونية
    </h1>
    
    <p class="text-xs md:text-sm text-gray-400 font-medium max-w-md mx-auto mb-5 leading-relaxed">
        قم بتعبئة البيانات أدناه لتوليد عقد قانوني معتمد 
    </p>

 <div x-data="{
        gregorian: '',
        hijri: '',
        time: '',
        initDateTime() {
            const now = new Date();
            
            // 1. Gregorian Date (YYYY-MM-DD)
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            this.gregorian = `${year}/${month}/${day}`;

            // 2. Hijri Date (آمن تماماً ومتوافق مع الجوالات والآيفون)
            try {
                const hijriFormatter = new Intl.DateTimeFormat('ar-SA-u-ca-islamic-umalqura', {
                    year: 'numeric', month: 'numeric', day: 'numeric'
                });
                
                // جلب أجزاء التاريخ بشكل منفصل لتفادي مشاكل الـ split والرموز المخفية
                const parts = hijriFormatter.formatToParts(now);
                let hDay = parts.find(p => p.type === 'day').value;
                let hMonth = parts.find(p => p.type === 'month').value;
                let hYear = parts.find(p => p.type === 'year').value;

                // تحويل الأرقام الهندية إلى إنجليزية إذا كانت قادمة من المتصفح كأرقام هندية
                const toEn = n => n.replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));
                
                hDay = String(toEn(hDay)).padStart(2, '0');
                hMonth = String(toEn(hMonth)).padStart(2, '0');
                hYear = toEn(hYear);

                this.hijri = `${hYear}/${hMonth}/${hDay} هـ`;
            } catch(e) {
                this.hijri = 'ــ'; // نص بديل بسيط في حال فشل النظام تماماً
            }

            // 3. Current Time (12h format)
            let hours = now.getHours();
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const ampm = hours >= 12 ? 'مساءً' : 'صباحاً';
            hours = hours % 12 || 12;
            this.time = `${String(hours).padStart(2, '0')}:${minutes} ${ampm}`;
        }
     }"
     x-init="initDateTime(); setInterval(() => initDateTime(), 60000)"
     x-transition:enter="transition ease-out duration-500"
     class="inline-flex flex-wrap items-center justify-center gap-3 md:gap-4 bg-gradient-to-b from-white to-gray-50/80 border border-gray-200/70 rounded-full px-5 py-2 text-[11px] text-gray-500 shadow-sm hover:shadow-md hover:border-blue-200 transition-all duration-300 font-semibold group select-none" 
     dir="rtl">
    
    <div class="flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-2.5 py-0.5 rounded-full border border-emerald-100 text-[10px] font-bold">
        <span class="relative flex h-1.5 w-1.5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
        </span>
        <span>مباشر الآن</span>
    </div>

    <span class="w-px h-3 bg-gray-200/80 hidden sm:block"></span>

    <div class="flex items-center gap-2">
        <svg class="w-3.5 h-3.5 text-gray-400 group-hover:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75h18V7.5H3V21.75Z" />
        </svg>
        <span x-text="gregorian" class="font-sans font-bold tracking-wide text-gray-700"></span>
        <span class="text-gray-300">/</span>
        <span x-text="hijri" class="text-gray-700 font-sans font-bold"></span>
    </div>

    <span class="w-px h-3 bg-gray-200/80"></span>

    <div class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-400 group-hover:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
        </svg>
        <span x-text="time" class="font-sans text-gray-700 font-bold"></span>
    </div>
</div>
</div>

<!---البيانات الاساسية --->
<div class="bg-white p-4 md:p-6 rounded-xl shadow-sm border border-gray-100">
    <h3 class="text-base md:text-lg font-bold text-gray-800 mb-6 border-b pb-2 flex items-center gap-2">
        <span>📋</span> البيانات الأساسية للعقد
    </h3>
    
    <div class="flex flex-col lg:grid lg:grid-cols-12 gap-6 items-start">
        
        <div class="lg:col-span-3 w-full select-none order-1">
            <label class="block text-xs font-black text-gray-700 mb-2 tracking-tight">شعار الطرف الأول (المنشأة)</label>
            <div class="relative group">
                <label class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-200 hover:border-blue-400 rounded-2xl cursor-pointer bg-gray-50/60 hover:bg-blue-50/20 transition-all duration-300 overflow-hidden shadow-xs">
                    @if ($p1_logo)
                        <img src="{{ $p1_logo->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-contain p-3.5 bg-white transition-transform duration-500 group-hover:scale-102">
                        
                        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs flex flex-col items-center justify-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="p-1.5 bg-white/20 rounded-xl text-white shadow-xs">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                            </span>
                            <span class="text-white text-xs font-black tracking-tight">تحديث شعار المنشأة</span>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center text-center p-4 space-y-2">
                            <span class="p-3 bg-white border border-gray-150 rounded-xl text-gray-400 group-hover:text-blue-500 group-hover:scale-105 transition-all duration-300 shadow-2xs">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-7 h-7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </span>
                            <div class="space-y-0.5">
                                <p class="text-xs text-gray-700 font-bold tracking-tight">ارفع شعار الطرف الأول</p>
                                <p class="text-[10px] text-gray-400 font-medium">PNG, JPG (بحد أقصى 2MB)</p>
                            </div>
                        </div>
                    @endif

                    <input type="file" wire:model="p1_logo" class="hidden" accept="image/*" />
                </label>

                <div wire:loading wire:target="p1_logo" class="absolute inset-0 bg-white/80 backdrop-blur-xs rounded-2xl flex flex-col items-center justify-center gap-2 z-10 transition-all">
                    <svg class="animate-spin h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-[10px] text-blue-600 font-black tracking-wider">جاري الرفع...</span>
                </div>
            </div>

            @error('p1_logo') 
                <div class="flex items-center gap-1 mt-1.5 text-rose-500 text-[10px] font-bold bg-rose-50/50 border border-rose-100 px-2.5 py-1 rounded-lg">
                    <span>{{ $message }}</span>
                </div> 
            @enderror
        </div>

        <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4 w-full order-2">
            <div class="w-full space-y-2.5 col-span-1 sm:col-span-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold transition-colors duration-200 @error('subject') text-red-600 @else text-gray-700 @enderror">
                        إسم العقد | موضوع العقد
                    </label>
                    @error('subject') 
                        <span class="text-[10px] font-bold bg-red-50 text-red-600 px-2 py-0.5 rounded-md border border-red-100 animate-pulse">
                            حقل إجباري مطلوب
                        </span>
                    @enderror
                </div>

                <div class="relative space-y-2">
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-sm">
                            💼
                        </div>
                        <select wire:model.live="selectedSubject"
                            class="w-full pr-9 pl-10 p-2.5 border rounded-xl text-xs bg-white font-medium transition-all duration-200 focus:outline-none appearance-none cursor-pointer
                            @error('subject') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400 @enderror">
                            <option value="">-- اختر من الخيارات الجاهزة هنا --</option>
                            @foreach($subjects as $sub)
                                <option value="{{ $sub }}">{{ $sub }}</option>
                            @endforeach
                            <option value="other">✍️ إدخال يدوي ...</option>
                        </select>
                        
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </div>

                    <div x-data="{ show: @entangle('isManualSubject') }" 
                         x-show="show" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="pt-0.5">
                        
                        <div class="relative rounded-xl shadow-inner">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-sm">
                                🖋️
                            </div>
                            <input type="text" wire:model.live="subject" placeholder="اكتب نوع أو موضوع العقد المخصص هنا يدوياً..."
                                class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 font-medium text-gray-800 transition-all duration-200 focus:outline-none
                                @error('subject') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-purple-200 bg-purple-50/10 focus:ring-4 focus:ring-purple-100/40 focus:border-purple-400 @enderror">
                        </div>
                    </div>
                </div>
            </div>
<!------تاريخ بداية العقد----->
<div class="w-full space-y-2.5 col-span-1 sm:col-span-2 relative isolation-auto max-w-full box-border" x-data="{
    gregorianDate: @entangle('start_date'), // المتغير الأصلي المربوط بالباك إند
    dateMode: 'gregorian', // 'gregorian' أو 'hijri'
    showHijriPicker: false,
    currentYear: 1447,
    currentMonth: 0,
    selectedDay: null,
    
    hijriMonths: ['محرم', 'صفر', 'ربيع الأول', 'ربيع الآخر', 'جمادى الأولى', 'جمادى الآخرة', 'رجب', 'شعبان', 'رمضان', 'شوال', 'ذو القعدة', 'ذو الحجة'],
    daysOfWeek: ['ح', 'ن', 'ث', 'ر', 'خ', 'ج', 'س'],

    init() {
        const today = new Date();
        const formatter = new Intl.DateTimeFormat('en-US-u-ca-islamic-umalqura', {year: 'numeric', month: 'numeric'});
        const parts = formatter.formatToParts(today);
        this.currentYear = parseInt(parts.find(p => p.type === 'year').value, 10);
        this.currentMonth = parseInt(parts.find(p => p.type === 'month').value, 10) - 1;
    },

    get daysInMonth() {
        let days = [];
        for (let d = 1; d <= 30; d++) {
            try {
                const testDate = this.hijriToGregorian(this.currentYear, this.currentMonth + 1, d);
                if (testDate) days.push(d);
            } catch(e) {}
        }
        return days;
    },

    hijriToGregorian(hYear, hMonth, hDay) {
        const hMonthIdx = hMonth - 1;
        const jd = Math.floor((11 * hYear + 3) / 30) + 354 * hYear + 30 * hMonthIdx - Math.floor((hMonthIdx - 1) / 2) + hDay + 1948440 - 385;
        const l = jd + 68569;
        const n = Math.floor((4 * l) / 146097);
        const l1 = l - Math.floor((146097 * n + 3) / 4);
        const i = Math.floor((4000 * (l1 + 1)) / 1461001);
        const l2 = l1 - Math.floor((1461 * i) / 4) + 31;
        const j = Math.floor((80 * l2) / 2447);
        const gDay = l2 - Math.floor((2447 * j) / 80);
        const l3 = Math.floor(j / 11);
        const gMonth = j + 2 - 12 * l3;
        const gYear = 100 * (n - 49) + i + l3;
        
        const pad = num => String(num).padStart(2, '0');
        return `${gYear}-${pad(gMonth)}-${pad(gDay)}`;
    },

    selectHijriDay(day) {
        this.selectedDay = day;
        this.gregorianDate = this.hijriToGregorian(this.currentYear, this.currentMonth + 1, day);
        this.showHijriPicker = false;
    },

    get formattedHijriDisplay() {
        if (!this.gregorianDate) return '';
        try {
            const formatter = new Intl.DateTimeFormat('en-US-u-ca-islamic-umalqura', {
                year: 'numeric', month: '2-digit', day: '2-digit'
            });
            const parts = formatter.formatToParts(new Date(this.gregorianDate));
            return `${parts.find(p => p.type === 'year').value}/${parts.find(p => p.type === 'month').value}/${parts.find(p => p.type === 'day').value}`;
        } catch(e) { return ''; }
    },

    // دالة احتساب التاريخ البديل الموافق ديناميكياً للعرض بالأسفل
    get formattedAlternativeDisplay() {
        if (!this.gregorianDate) return '';
        try {
            const d = new Date(this.gregorianDate);
            if (isNaN(d.getTime())) return '';
            
            if (this.dateMode === 'gregorian') {
                const formatter = new Intl.DateTimeFormat('ar-SA-u-ca-islamic-umalqura', {
                    day: 'numeric', month: 'long', year: 'numeric'
                });
                return formatter.format(d);
            } else {
                const formatter = new Intl.DateTimeFormat('ar-SA', {
                    day: 'numeric', month: 'long', year: 'numeric'
                });
                return formatter.format(d);
            }
        } catch(e) { return ''; }
    }
}">
    
    <div class="flex flex-wrap items-center justify-between gap-2 mb-2 w-full box-border">
        <label class="block text-xs font-bold text-gray-700">تاريخ بداية وسريان العقد</label>
        
        <div class="flex items-center gap-1 bg-gray-100 p-0.5 rounded-lg border border-gray-200 text-[10px] font-bold">
            <button type="button" @click="dateMode = 'gregorian'; showHijriPicker = false;"
                :class="dateMode === 'gregorian' ? 'bg-white text-blue-600 shadow-xs' : 'text-gray-500'"
                class="px-2.5 py-1 rounded-md transition-all duration-150">
                📅 ميلادي
            </button>
            <button type="button" @click="dateMode = 'hijri';"
                :class="dateMode === 'hijri' ? 'bg-white text-orange-600 shadow-xs' : 'text-gray-500'"
                class="px-2.5 py-1 rounded-md transition-all duration-150">
                🌙 هجري
            </button>
        </div>
    </div>
        
    <div class="relative rounded-xl shadow-xs w-full box-border block max-w-full">
        
        <div x-show="dateMode === 'gregorian'" class="w-full relative box-border block max-w-full">
            <div @click="$refs.gregInput.showPicker()" class="absolute inset-y-0 right-0 pr-3 flex items-center z-20 cursor-pointer text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75h18V7.5H3V21.75Z" />
                </svg>
            </div>
            <input type="date" x-ref="gregInput" @click="$el.showPicker()" x-model="gregorianDate" dir="rtl"
                style="-webkit-appearance: none; -moz-appearance: none; appearance: none;"
                class="w-full pr-10 pl-4 py-2.5 h-11 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:ring-4 focus:ring-blue-50 focus:border-blue-400 bg-white cursor-pointer text-right box-border block max-w-full [&::-webkit-calendar-picker-indicator]:opacity-0 [&::-webkit-calendar-picker-indicator]:absolute [&::-webkit-calendar-picker-indicator]:inset-0 [&::-webkit-calendar-picker-indicator]:w-full [&::-webkit-calendar-picker-indicator]:h-full [&::-webkit-calendar-picker-indicator]:cursor-pointer">
        </div>

        <div x-show="dateMode === 'hijri'" class="w-full relative box-border block max-w-full" style="display: none;">
            <div @click="showHijriPicker = !showHijriPicker" class="absolute inset-y-0 right-0 pr-3 flex items-center z-20 cursor-pointer text-orange-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75h18V7.5H3V21.75Z" />
                </svg>
            </div>
            <input type="text" readonly :value="formattedHijriDisplay" @click="showHijriPicker = !showHijriPicker" 
                placeholder="اضغط لاختيار التاريخ الهجري..." dir="rtl"
                class="w-full pr-10 pl-4 py-2.5 h-11 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:ring-4 focus:ring-orange-50/60 focus:border-orange-400 bg-white cursor-pointer text-right box-border block max-w-full">
        </div>
    </div>

    <div x-show="formattedAlternativeDisplay" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-[-5px]"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="rounded-xl p-2.5 mt-1.5 flex items-start gap-2.5 select-none text-right border transition-all duration-300"
         :class="dateMode === 'gregorian' ? 'bg-blue-50/60 border-blue-100/70 text-blue-800' : 'bg-orange-50/50 border-orange-100/70 text-orange-800'"
         style="display: none;">
         
        <div class="mt-0.5 shrink-0">
            <svg class="w-3.5 h-3.5" :class="dateMode === 'gregorian' ? 'text-blue-500' : 'text-orange-500'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
            </svg>
        </div>

        <div class="flex flex-col gap-0.5">
            <span class="text-[10px] font-medium tracking-wide opacity-75" x-text="dateMode === 'gregorian' ? 'الموافق هجرياً' : 'الموافق ميلادياً'"></span>
            <span class="text-xs font-bold leading-tight" x-text="formattedAlternativeDisplay"></span>
        </div>
    </div>

    <div x-show="dateMode === 'hijri' && showHijriPicker" @click.outside="showHijriPicker = false"
         class="absolute z-50 mt-1 right-0 left-0 sm:left-auto bg-white border border-gray-200 rounded-2xl p-4 shadow-xl w-full sm:w-72 max-w-full box-border text-right"
         style="display: none;">
        
        <div class="flex items-center justify-between gap-2 mb-3 w-full box-border">
            <button type="button" @click="currentMonth--; if(currentMonth < 0) { currentMonth = 11; currentYear--; }" class="p-1.5 hover:bg-gray-100 rounded-lg text-xs font-bold select-none">➡️</button>
            <div class="text-xs font-bold text-gray-800 select-none">
                <span x-text="hijriMonths[currentMonth]"></span>
                <span x-text="currentYear"></span>
            </div>
            <button type="button" @click="currentMonth++; if(currentMonth > 11) { currentMonth = 0; currentYear++; }" class="p-1.5 hover:bg-gray-100 rounded-lg text-xs font-bold select-none">⬅️</button>
        </div>

        <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-gray-400 mb-1 w-full box-border">
            <template x-for="day in daysOfWeek">
                <div class="py-1" x-text="day"></div>
            </template>
        </div>

        <div class="grid grid-cols-7 gap-1 text-center w-full box-border">
            <template x-for="day in daysInMonth">
                <button type="button" @click="selectHijriDay(day)"
                    :class="selectedDay === day ? 'bg-orange-500 text-white font-bold' : 'hover:bg-orange-50 text-gray-700 font-medium'"
                    class="py-1.5 text-xs rounded-lg transition select-none" x-text="day"></button>
            </template>
        </div>
    </div>
</div>

<!-------تاريخ نهاية العقد------->
       

            <div class="w-full col-span-1 sm:col-span-2 space-y-2.5">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold transition-colors duration-200 @error('city') text-red-600 @else text-gray-700 @enderror">
                        المدينة أو مكان إبرام العقد
                    </label>
                    @error('city') 
                        <span class="text-[10px] font-bold bg-red-50 text-red-600 px-2 py-0.5 rounded-md border border-red-100 animate-pulse">
                            حقل إجباري مطلوب
                        </span>
                    @enderror
                </div>

                <div class="relative space-y-2">
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-sm">
                            📍
                        </div>
                        <select wire:model.live="selectedCity" 
                            class="w-full pr-9 pl-10 p-2.5 border rounded-xl text-xs bg-white font-medium transition-all duration-200 focus:outline-none appearance-none cursor-pointer
                            @error('city') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400 @enderror">
                            <option value="">-- اختر المدينة من هنا --</option>
                            @foreach($cities as $c) 
                                <option value="{{ $c }}">{{ $c }}</option> 
                            @endforeach
                            <option value="other">🗺️ مدينة أخرى (إدخال يدوي)...</option>
                        </select>
                        
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </div>

                    <div x-data="{ show: @entangle('isManualCity') }" 
                         x-show="show" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="pt-0.5">
                        
                        <div class="relative rounded-xl shadow-inner">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-sm">
                                ✍️
                            </div>
                            <input type="text" wire:model.live="city" 
                                placeholder="اكتب اسم المدينة المخصصة هنا يدوياً..."
                                class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all duration-200 focus:outline-none
                                @error('city') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-purple-200 bg-purple-50/10 focus:ring-4 focus:ring-purple-100/40 focus:border-purple-400 @enderror">
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="lg:col-span-3 w-full select-none order-3">
            <label class="block text-xs font-black text-gray-700 mb-2 tracking-tight">شعار الطرف الثاني (المؤسسة/الشركة)</label>
            
            <div class="relative group">
                <label class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-200 hover:border-purple-400 rounded-2xl cursor-pointer bg-gray-50/60 hover:bg-purple-50/20 transition-all duration-300 overflow-hidden shadow-xs">
                    
                    @if ($p2_logo)
                        <img src="{{ $p2_logo->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-contain p-3.5 bg-white transition-transform duration-500 group-hover:scale-102">
                        
                        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs flex flex-col items-center justify-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="p-1.5 bg-white/20 rounded-xl text-white shadow-xs">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                            </span>
                            <span class="text-white text-xs font-black tracking-tight">تحديث شعار الطرف الثاني</span>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center text-center p-4 space-y-2">
                            <span class="p-3 bg-white border border-gray-150 rounded-xl text-gray-400 group-hover:text-purple-500 group-hover:scale-105 transition-all duration-300 shadow-2xs">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-7 h-7">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </span>
                            <div class="space-y-0.5">
                                <p class="text-xs text-gray-700 font-bold tracking-tight">ارفع شعار الطرف الثاني</p>
                                <p class="text-[10px] text-gray-400 font-medium">PNG, JPG (بحد أقصى 2MB)</p>
                            </div>
                        </div>
                    @endif

                    <input type="file" wire:model="p2_logo" class="hidden" accept="image/*" />
                </label>

                <div wire:loading wire:target="p2_logo" class="absolute inset-0 bg-white/80 backdrop-blur-xs rounded-2xl flex flex-col items-center justify-center gap-2 z-10 transition-all">
                    <svg class="animate-spin h-5 w-5 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-[10px] text-purple-600 font-black tracking-wider">جاري معالجة ورفع الصورة...</span>
                </div>
            </div>

            @error('p2_logo') 
                <div class="flex items-center gap-1 mt-1.5 text-rose-500 text-[10px] font-bold bg-rose-50/50 border border-rose-100 px-2.5 py-1 rounded-lg">
                    <span>{{ $message }}</span>
                </div> 
            @enderror
        </div>

    </div>
</div>

<!--البيانات الاساسية-->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 w-full">
    
    <div class="bg-white p-5 md:p-6 rounded-xl shadow-sm border border-gray-150 border-t-4 border-t-blue-600 w-full overflow-hidden transition-all duration-200"
         x-data="{ docType: 'cr' }">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm md:text-base font-bold text-blue-700 flex items-center gap-2">
                <span>🏢</span> بيانات الطرف الأول (مُعدّ العقد)
            </h3>
        </div>
        
        <div class="space-y-3.5">
            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">🏢</div>
                <input type="text" wire:model.live="party_one_name" 
                    class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none
                    @error('party_one_name') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400 @enderror" 
                    placeholder="اسم المنشأة أو الكيان التجاري للطرف الأول">
            </div>

            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">📄</div>
                <select x-model="docType" 
                        class="w-full pr-9 p-2.5 border border-gray-200 bg-white rounded-xl text-xs font-bold text-gray-700 focus:outline-none focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400 cursor-pointer appearance-none">
                    <option value="cr">💼 السجل التجاري</option>
                    <option value="unified">🆔 الرقم الموحد (700)</option>
                    <option value="national_id">🪪 رقم الهوية الوطنية</option>
                    <option value="passport">✈️ رقم جواز السفر</option>
                    <option value="card">💳 رقم البطاقة / أخرى</option>
                </select>
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                </div>
            </div>
          
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">🪪</div>
                    <input type="text"
                        wire:model.live="p1_unified_id" 
                        class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none
                        @error('p1_unified_id') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400 @enderror" 
                        :placeholder="docType === 'cr' ? 'رقم السجل التجاري...' : 
                                      docType === 'unified' ? 'الرقم الموحد (700)...' : 
                                      docType === 'national_id' ? 'رقم الهوية الوطنية...' : 
                                      docType === 'passport' ? 'رقم جواز السفر...' : 'رقم الوثيقة / البطاقة...'">
                </div>
                    
             <div class="relative rounded-xl shadow-xs select-none w-full max-w-full box-border block">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                    </svg>
                </div>
                
                <input type="text" 
                       wire:model="p1_cr_date" 
                       :placeholder="docType === 'cr' ? 'تاريخ إصدار السجل...' : 
                                     docType === 'unified' ? 'تاريخ الرقم الموحد...' : 
                                     docType === 'national_id' ? 'تاريخ انتهاء الهوية...' : 
                                     docType === 'passport' ? 'تاريخ انتهاء الجواز...' : 'تاريخ إصدار الوثيقة...'"
                       onfocus="(this.type='date'); this.showPicker();"
                       onblur="if(!this.value) this.type='text';"
                       style="-webkit-appearance: none; -moz-appearance: none; appearance: none;"
                       class="w-full pr-9 pl-3 p-2.5 border rounded-xl text-xs font-bold text-gray-800 transition-all focus:outline-none cursor-pointer tracking-wide block max-w-full box-border text-right
                       
                       /* حيلة سحرية لإخفاء وتصفير مؤشرات متصفحات الجوال الافتراضية لمنع تمدد الحقل */
                       [&::-webkit-calendar-picker-indicator]:opacity-0 
                       [&::-webkit-calendar-picker-indicator]:absolute 
                       [&::-webkit-calendar-picker-indicator]:inset-0 
                       [&::-webkit-calendar-picker-indicator]:w-full 
                       [&::-webkit-calendar-picker-indicator]:h-full 
                       [&::-webkit-calendar-picker-indicator]:cursor-pointer
                       [&::-webkit-inner-spin-button]:appearance-none
                       [&::-webkit-clear-button]:appearance-none
            
                       @error('p1_cr_date') border-rose-400 bg-rose-50/20 focus:ring-4 focus:ring-rose-100/50 focus:border-rose-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400 @enderror">
            </div>
            </div>

            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">👤</div>
                <input type="text" wire:model="p1_representative" 
                    class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none
                    @error('p1_representative') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400 @enderror" 
                    placeholder="اسم المفوض أو المندوب بالتوقيع">
            </div>

            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">📍</div>
                <input type="text" wire:model="p1_address" 
                    class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none
                    @error('p1_address') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400 @enderror" 
                    placeholder="العنوان الوطني المسجل (مثال: الرياض - حي الحزم...)">
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">📞</div>
                    <input type="text" inputmode="numeric" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        wire:model="p1_phone" 
                        class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none text-left" 
                        dir="ltr" placeholder="05xxxxxxxx">
                </div>
                
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">✉️</div>
                    <input type="email" wire:model.blur="p1_email" oninput="this.value = this.value.replace(/\s/g, '')"
                        class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none text-left" 
                        dir="ltr" placeholder="name@company.com">
                </div>
            </div>
        </div>
     </div>

    <div class="bg-white p-5 md:p-6 rounded-xl shadow-sm border border-gray-150 border-t-4 border-t-orange-500 w-full overflow-hidden transition-all duration-200"
         x-data="{ docType: 'cr' }">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm md:text-base font-bold text-orange-700 flex items-center gap-2">
                <span>👤</span> بيانات الطرف الثاني 
            </h3>
        </div>
        
        <div class="space-y-3.5">
            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">🏢</div>
                <input type="text" wire:model.live="party_two_name" 
                    class="w-full pr-9 p-2.5 border rounded-xl ttext-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none
                    @error('party_two_name') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-orange-50/60 focus:border-orange-400 @enderror" 
                    placeholder="اسم المنشأة أو الكيان التجاري للطرف الثاني">
            </div>

            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">📄</div>
                <select x-model="docType" 
                        class="w-full pr-9 p-2.5 border border-gray-200 bg-white rounded-xl text-xs font-bold text-gray-700 focus:outline-none focus:ring-4 focus:ring-orange-50/60 focus:border-orange-400 cursor-pointer appearance-none">
                    <option value="cr">💼 السجل التجاري</option>
                    <option value="unified">🆔 الرقم الموحد (700)</option>
                    <option value="national_id">🪪 رقم الهوية الوطنية</option>
                    <option value="passport">✈️ رقم جواز السفر</option>
                    <option value="card">💳 رقم البطاقة / أخرى</option>
                </select>
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                </div>
            </div>
         
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">🪪</div>
                    <input type="text" 
                        wire:model="p2_unified_id" 
                        class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none
                        @error('p2_unified_id') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-orange-50/60 focus:border-orange-400 @enderror" 
                        :placeholder="docType === 'cr' ? 'رقم السجل التجاري...' : 
                                      docType === 'unified' ? 'الالرقم الموحد (700)...' : 
                                      docType === 'national_id' ? 'رقم الهوية الوطنية...' : 
                                      docType === 'passport' ? 'رقم جواز السفر...' : 'رقم الوثيقة / البطاقة...'">
                </div>

               <div class="relative rounded-xl shadow-xs select-none w-full max-w-full box-border block">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                        </svg>
                    </div>
                    
                    <input type="text" 
                           wire:model="p2_cr_date" 
                           :placeholder="docType === 'cr' ? 'تاريخ إصدار السجل...' : 
                                         docType === 'unified' ? 'تاريخ الرقم الموحد...' : 
                                         docType === 'national_id' ? 'تاريخ انتهاء الهوية...' : 
                                         docType === 'passport' ? 'تاريخ انتهاء الجواز...' : 'تاريخ إصدار الوثيقة...'"
                           onfocus="(this.type='date'); this.showPicker();"
                           onblur="if(!this.value) this.type='text';"
                           style="-webkit-appearance: none; -moz-appearance: none; appearance: none;"
                           class="w-full pr-9 pl-3 p-2.5 border rounded-xl text-xs font-bold text-gray-800 transition-all focus:outline-none cursor-pointer tracking-wide block max-w-full box-border text-right
                           
                           /* حيلة سحرية لإخفاء وتصفير مؤشرات متصفحات الجوال الافتراضية لمنع تمدد الحقل */
                           [&::-webkit-calendar-picker-indicator]:opacity-0 
                           [&::-webkit-calendar-picker-indicator]:absolute 
                           [&::-webkit-calendar-picker-indicator]:inset-0 
                           [&::-webkit-calendar-picker-indicator]:w-full 
                           [&::-webkit-calendar-picker-indicator]:h-full 
                           [&::-webkit-calendar-picker-indicator]:cursor-pointer
                           [&::-webkit-inner-spin-button]:appearance-none
                           [&::-webkit-clear-button]:appearance-none
                
                           @error('p1_cr_date') border-rose-400 bg-rose-50/20 focus:ring-4 focus:ring-rose-100/50 focus:border-rose-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-orange-50/60 focus:border-orange-400 @enderror">
                </div>
            </div>

            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">👤</div>
                <input type="text" wire:model="p2_representative" 
                    class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none
                    @error('p2_representative') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-orange-50/60 focus:border-orange-400 @enderror" 
                    placeholder="اسم المفوض أو المندوب بالتوقيع">
            </div>

            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">📍</div>
                <input type="text" wire:model="p2_address" 
                    class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none
                    @error('p2_address') border-red-400 bg-red-50/20 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-orange-50/60 focus:border-orange-400 @enderror" 
                    placeholder="العنوان الوطني المسجل كاملاً">
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">📞</div>
                    <input type="text" inputmode="numeric" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        wire:model="p2_phone" 
                        class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none text-left" 
                        dir="ltr" placeholder="05xxxxxxxx">
                </div>
                
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 text-xs">✉️</div>
                    <input type="email" wire:model.blur="p2_email" oninput="this.value = this.value.replace(/\s/g, '')"
                        class="w-full pr-9 p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none text-left" 
                        dir="ltr" placeholder="name@company.com">
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    input[type="date"]::-webkit-calendar-picker-indicator {
        opacity: 0;
        cursor: pointer;
    }
</style>
<!----------البنود-->
<div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-150 w-full overflow-hidden space-y-6">
    
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-gray-100 pb-4">
        <div class="text-right">
            <h3 class="text-sm md:text-base font-bold text-gray-800 flex items-center gap-2">
                <span class="p-2 bg-blue-50/80 text-blue-600 rounded-xl text-xs">📝</span>
                <span>بنود واتفاقيات العقد القانونية</span>
            </h3>
            <p class="text-[11px] text-gray-400 mt-0.5">قم بإدارة وتنسيق البنود وصياغة الالتزامات الخاصة بالاتفاقية</p>
        </div>
        
        <button wire:click="addItem" 
                class="w-full sm:w-fit justify-center bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all duration-200 shadow-sm hover:shadow-md flex items-center gap-1.5 shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            إضافة بند مخصص جديد
        </button>
    </div>

    <div class="bg-blue-50/30 border border-blue-100 p-4 rounded-2xl space-y-3">
        <div class="flex items-center gap-2">
            <span class="text-xs">💡</span>
            <h4 class="text-xs font-bold text-blue-900">بنود جاهزة مقترحة للاتفاقية (اضغط لإضافة البند فوراً):</h4>
        </div>
       <div class="flex flex-wrap gap-2">
    @foreach($suggestedTemplates as $index => $template)
        @php
            // التحقق إذا كان البند تم إضافته بالفعل لتغيير المظهر واستبعاد النقر المكرر
            $alreadyAdded = collect($items)->contains('title', $template['title']);
        @endphp
        <button type="button"
                @if(!$alreadyAdded) wire:click="addSuggestedTemplate({{ $index }})" @endif
                class="text-[11px] font-semibold px-3 py-1.5 rounded-xl transition-all duration-200 border flex items-center gap-1.5
                {{ $alreadyAdded 
                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200 cursor-not-allowed opacity-75' 
                    : 'bg-white text-gray-700 border-gray-200 hover:border-blue-400 hover:text-blue-600 hover:bg-blue-50/50 shadow-sm' 
                }}">
            @if($alreadyAdded)
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            @else
                <span class="text-blue-500 font-bold">+</span>
            @endif
            {{ $template['title'] }}
        </button>
    @endforeach
</div>
    </div>

    <div x-data="{ showAlert: true }" 
         x-show="showAlert"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         class="relative bg-gradient-to-r from-amber-50/80 to-orange-50/40 border border-amber-200/80 p-4 rounded-xl flex items-start gap-3 shadow-sm hover:shadow-md hover:border-amber-300 transition-all duration-300 overflow-hidden group">
    
        <div class="absolute right-0 top-0 bottom-0 w-[4px] bg-amber-500 rounded-r-xl transform scale-y-0 group-hover:scale-y-100 transition-transform duration-300 origin-center"></div>
    
        <div class="relative p-2 bg-amber-100 text-amber-700 rounded-xl shrink-0 mt-0.5">
            <span class="absolute inset-0 rounded-xl bg-amber-400 opacity-20 animate-ping"></span>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 relative z-10 animate-pulse">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
        </div>
    
        <div class="space-y-1 flex-1 pl-6">
            <h4 class="text-xs font-bold text-amber-900 flex items-center gap-1.5 tracking-wide">
                <span>ملاحظة :</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-amber-200/60 text-amber-800 animate-bounce [animation-duration:2s]">تحديث تلقائي</span>
            </h4>
            <p class="text-[11px] text-amber-850 leading-relaxed font-semibold">
                بند <span class="text-amber-950 underline decoration-amber-400/60 decoration-2 underline-offset-2">(التمهيد والمدخل القانوني)</span> للاتفاقية يتم توليده وتضمينه تلقائياً في المستند النهائي بناءً على بيانات الأطراف المدخلة أعلاه، لا حاجة لإضافته يدوياً هنا.
            </p>
        </div>
    
        <button @click="showAlert = false" class="absolute left-2.5 top-2.5 p-1 text-amber-400 hover:text-amber-700 hover:bg-amber-100/50 rounded-lg transition-all" title="إخفاء التنبيه">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    @php $isAdded = $this->isDurationClauseAdded(); @endphp
    <div class="bg-gray-50/50 p-4 rounded-2xl border border-gray-100 grid grid-cols-1 sm:grid-cols-3 gap-3.5 items-end">
        <div>
            <label class="block text-[11px] font-bold text-gray-400 mb-1.5">مدة سريان العقد</label>
            <input type="text" wire:model.live="contract_duration_value" 
                   @disabled($isAdded)
                   class="w-full p-2.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 focus:outline-none transition-all
                          {{ $isAdded ? 'bg-gray-100/80 border-gray-200 text-gray-400 cursor-not-allowed shadow-inner' : 'bg-white border-gray-200 focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400' }}"
                   placeholder="{{ $isAdded ? '🔒 تم إدراج البند بنجاح' : 'مثال: سنة، 6، سنتين...' }}">
        </div>

        <div class="relative">
            <label class="block text-[11px] font-bold text-gray-400 mb-1.5">وحدة القياس الزمنية</label>
            <div class="relative rounded-xl">
                <select wire:model.live="contract_duration_type" 
                        @disabled($isAdded)
                        class="w-full pl-8 pr-3 p-2.5 border rounded-xl text-xs font-semibold focus:outline-none transition-all appearance-none cursor-pointer
                               {{ $isAdded ? 'bg-gray-100/80 border-gray-200 text-gray-400 cursor-not-allowed' : 'bg-white border-gray-200 focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400' }}">
                    <option value="years">📅 سنوات</option>
                    <option value="months">🌙 أشهر</option>
                    <option value="custom">☀️ أيام</option>
                </select>
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>
            </div>
        </div>

        <div>
            @if($isAdded)
                <button type="button" disabled 
                        class="w-full bg-emerald-500 text-white font-bold text-xs p-3 rounded-xl flex items-center justify-center gap-1.5 cursor-not-allowed shadow-sm border border-emerald-600/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    تم تضمين البند في المسودة
                </button>
            @else
                <button type="button" wire:click="generateDurationClause" 
                        class="w-full bg-gray-800 hover:bg-gray-900 text-white font-bold text-xs p-3 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
                    ✨ إدراج كبند تلقائي ذكي
                </button>
            @endif
        </div>
    </div>

    <div class="space-y-4">
        @foreach($items as $index => $item)
            <div class="group border border-gray-150 rounded-2xl bg-white transition-all duration-300 hover:border-blue-300 hover:shadow-md hover:shadow-blue-50/30 overflow-hidden flex flex-col md:flex-row" wire:key="contract-item-{{ $index }}">
                
                <div class="bg-gray-50/60 md:w-14 flex md:flex-col items-center justify-between md:justify-start p-3 border-b md:border-b-0 md:border-l border-gray-100 gap-3 shrink-0">
                    <div class="w-7 h-7 rounded-full bg-white border border-gray-200 text-gray-500 flex items-center justify-center font-extrabold text-xs shadow-sm group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 transition-all duration-300">
                        {{ $index + 1 }}
                    </div>
                    
                    <div class="flex md:flex-col items-center gap-1 bg-white md:bg-transparent px-2 py-0.5 md:p-0 rounded-lg border border-gray-200/40 md:border-none shadow-sm md:shadow-none">
                        @if($index > 0)
                            <button wire:click="moveUp({{ $index }})" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="تحريك لأعلى">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
                                </svg>
                            </button>
                        @endif

                        @if($index < count($items) - 1)
                            <button wire:click="moveDown({{ $index }})" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="تحريك لأسفل">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        @endif

                        <button wire:click="removeItem({{ $index }})" class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="حذف هذا البند">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-4 md:p-5 flex-1 space-y-4" x-data="{ 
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
                                $wire.set('items.{{ $index }}.content', textarea.value);
                                textarea.focus();
                                return;
                            }
                        }
                        
                        textarea.value = text.substring(0, start) + replacement + text.substring(end);
                        $wire.set('items.{{ $index }}.content', textarea.value);
                        textarea.focus();
                        const newCursorPos = start + replacement.length;
                        textarea.setSelectionRange(newCursorPos, newCursorPos);
                    }
                }">
                    <div>
                        @php
                            $arabicNumbers = [
                                1 => 'الأول', 2 => 'الثاني', 3 => 'الثالث', 4 => 'الرابع', 5 => 'الخامس',
                                6 => 'السادس', 7 => 'السابع', 8 => 'الثامن', 9 => 'التاسع', 10 => 'العاشر',
                                11 => 'الحادي عشر', 12 => 'الثاني عشر', 13 => 'الثالث عشر', 14 => 'الرابع عشر', 15 => 'الخامس عشر'
                            ];
                            $currentTerm = $arabicNumbers[$index + 1] ?? ($index + 1);
                        @endphp
                    
                        <label class="block text-[11px] font-bold mb-1 transition-colors @error('items.'.$index.'.title') text-red-500 @else text-gray-400 @enderror">
                            عنوان ومسمى البند الرقمي @error('items.'.$index.'.title') <span class="text-[10px] font-bold text-red-500 bg-red-50 px-1.5 rounded">(مطلب صياغة أساسي)</span> @enderror
                        </label>
                        
                        <div class="flex items-center gap-2 border-b pb-1.5 focus-within:border-blue-500 transition-all 
                            @error('items.'.$index.'.title') border-red-300 @else border-gray-100 @enderror">
                            
                            <span class="text-xs font-black text-gray-700 select-none bg-gray-100/70 px-2 py-0.5 rounded-lg border border-gray-200/50 shrink-0">
                                البند {{ $currentTerm }}
                            </span>
                    
                            <input type="text" wire:model.live="items.{{ $index }}.title" 
                                class="w-full p-0 bg-transparent font-bold transition-all focus:outline-none focus:ring-0 border-none text-base md:text-xs font-medium text-gray-800 placeholder-gray-300" 
                                placeholder="مثال: التزامات وحقوق الطرف الثاني، التعويضات والفسخ...">
                        </div>
                    </div>
                    
                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center">
                            <label class="block text-[11px] font-bold transition-colors @error('items.'.$index.'.content') text-red-500 @else text-gray-400 @enderror">
                                الصياغة والمحتوى التفصيلي للبند @error('items.'.$index.'.content') <span class="text-[10px] font-bold text-red-500 bg-red-50 px-1.5 rounded">(مطلوب)</span> @enderror
                            </label>
                            
                            <div class="flex items-center gap-0.5 bg-gray-100/80 p-0.5 rounded-xl border border-gray-200/50 shadow-sm transition-all focus-within:bg-white">
                                <button type="button" @click="insertFormat('bullet')" 
                                        class="p-1 hover:bg-white text-gray-500 hover:text-blue-600 rounded-lg transition-all flex items-center justify-center" 
                                        title="قائمة منقطة (•)">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16M4 6h.01M4 12h.01M4 18h.01" />
                                    </svg>
                                </button>
                                
                                <button type="button" @click="insertFormat('number')" 
                                        class="p-1 hover:bg-white text-gray-500 hover:text-blue-600 rounded-lg transition-all flex items-center justify-center" 
                                        title="قائمة رقمية (1.)">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 6h13M7 12h13M7 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                    </svg>
                                </button>
                        
                                <span class="w-[1px] h-3 bg-gray-300 block mx-1"></span>
                        
                                <button type="button" @click="insertFormat('clear')" 
                                        class="p-1 hover:bg-red-50 text-gray-400 hover:text-red-600 rounded-lg transition-all flex items-center justify-center" 
                                        title="تنظيف النص السريع من الترقيم">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16M10 11l4 4m0-4l-4 4" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                
                        <div class="w-full" 
                             x-data="{
                                resize() {
                                    this.$refs.textarea.style.height = 'auto';
                                    this.$refs.textarea.style.height = this.$refs.textarea.scrollHeight + 'px';
                                }
                             }"
                             x-init="
                                $nextTick(() => resize());
                                $watch('items.{{ $index }}.content', () => resize());
                             ">
                             
                            <textarea x-ref="textarea" 
                                      wire:model.live="items.{{ $index }}.content" 
                                      @input="resize()"
                                      rows="3" 
                                      dir="rtl"
                                      class="w-full p-3.5 border rounded-xl text-base md:text-xs font-medium text-gray-800 transition-all focus:outline-none resize-none min-h-[90px] leading-relaxed overflow-hidden text-right box-border block
                                      @error('items.'.$index.'.content') border-red-400 bg-red-50/10 focus:ring-4 focus:ring-red-100/50 focus:border-red-500 @else border-gray-200 bg-white focus:ring-4 focus:ring-blue-50/60 focus:border-blue-400 @enderror" 
                                      placeholder="اكتب التزامات وتفاصيل هذا البند القانوني هنا..."></textarea>
                        </div>
                    </div>
                </div>

            </div>
        @endforeach
    </div>

</div>
<!--نهاية البنود-----------
-->
<!--upload file-->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
    
    <div class="bg-white p-5 md:p-6 rounded-2xl border border-gray-150 shadow-sm flex flex-col gap-4 transition-all duration-300 hover:shadow-md hover:shadow-blue-50/20">
        <div class="flex items-center justify-between">
            <label class="text-xs font-bold text-gray-700 flex items-center gap-2">
                <span class="w-7 h-7 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs shadow-sm border border-blue-100/50">🏢</span>
                ملفات ومستندات الطرف الأول الرسمية
            </label>
            <span id="counter-one" class="hidden text-[10px] bg-blue-50 text-blue-700 font-bold px-2.5 py-0.5 rounded-md border border-blue-100/70 animate-pulse">
                0 ملفات
            </span>
        </div>
        
        <div class="relative group">
            <input type="file" id="party-one-files" name="party_one_files[]" multiple class="hidden" onchange="handleAdvancedUpload('party-one-files', 'preview-one', 'counter-one')">
            <label for="party-one-files" class="w-full min-h-[140px] bg-gray-50/40 group-hover:bg-blue-50/10 border-2 border-dashed border-gray-200 group-hover:border-blue-400 rounded-xl transition-all duration-300 flex flex-col items-center justify-center gap-2.5 cursor-pointer p-5 text-center">
                <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-gray-400 group-hover:text-blue-500 group-hover:-translate-y-1 transition-all duration-300 border border-gray-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                    </svg>
                </div>
                <div class="flex flex-col gap-0.5">
                    <span class="font-bold text-xs text-gray-700 group-hover:text-blue-600 transition-colors">انقر هنا أو اسحب الملفات لرفعها</span>
                    <span class="text-[10px] text-gray-400 font-medium tracking-wide">الخلاصة المدعومة: PDF, JPG, PNG (الأقصى 10MB)</span>
                </div>
            </label>
        </div>
        
        <div id="preview-one" class="hidden flex flex-col gap-2 max-h-[160px] overflow-y-auto pr-1 scrollbar-thin"></div>
    </div>

    <div class="bg-white p-5 md:p-6 rounded-2xl border border-gray-150 shadow-sm flex flex-col gap-4 transition-all duration-300 hover:shadow-md hover:shadow-purple-50/20">
        <div class="flex items-center justify-between">
            <label class="text-xs font-bold text-gray-700 flex items-center gap-2">
                <span class="w-7 h-7 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xs shadow-sm border border-purple-100/50">👥</span>
                ملفات ومستندات الطرف الثاني الرسمية
            </label>
            <span id="counter-two" class="hidden text-[10px] bg-purple-50 text-purple-700 font-bold px-2.5 py-0.5 rounded-md border border-purple-100/70 animate-pulse">
                0 ملفات
            </span>
        </div>
        
        <div class="relative group">
            <input type="file" id="party-two-files" name="party_two_files[]" multiple class="hidden" onchange="handleAdvancedUpload('party-two-files', 'preview-two', 'counter-two')">
            <label for="party-two-files" class="w-full min-h-[140px] bg-gray-50/40 group-hover:bg-purple-50/10 border-2 border-dashed border-gray-200 group-hover:border-purple-400 rounded-xl transition-all duration-300 flex flex-col items-center justify-center gap-2.5 cursor-pointer p-5 text-center">
                <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-gray-400 group-hover:text-purple-500 group-hover:-translate-y-1 transition-all duration-300 border border-gray-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                    </svg>
                </div>
                <div class="flex flex-col gap-0.5">
                    <span class="font-bold text-xs text-gray-700 group-hover:text-purple-600 transition-colors">انقر هنا أو اسحب الملفات لرفعها</span>
                    <span class="text-[10px] text-gray-400 font-medium tracking-wide">الخلاصة المدعومة: PDF, JPG, PNG (الأقصى 10MB)</span>
                </div>
            </label>
        </div>
        
        <div id="preview-two" class="hidden flex flex-col gap-2 max-h-[160px] overflow-y-auto pr-1 scrollbar-thin"></div>
    </div>

</div>

<!-التوقيع الالكتروني--->
<div class="space-y-6 w-full">
    <div class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-gray-150">
        
        <div class="flex items-center gap-3 mb-6 border-b border-gray-100 pb-4">
            <div class="p-2 bg-gray-50/80 text-gray-500 rounded-xl shrink-0 border border-gray-200/40">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm md:text-base font-bold text-gray-800 flex items-center gap-1.5">
                    <span>التواقيع والاعتمادات الإلكترونية للأطراف</span>
                    <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-0.5 rounded-md tracking-wide">(اختياري)</span>
                </h3>
                <p class="text-[11px] text-gray-400 mt-0.5">يمكنك رسم التوقيع الحي داخل اللوحة أو رفع الختم الرسمي مباشرةً لاعتماده بالوثيقة</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="flex flex-col items-center w-full" 
                 x-data="{ 
                    signMode: '{{ $p1_signature_image ? 'upload' : 'draw' }}',
                    switchToDraw() {
                        this.signMode = 'draw';
                        @this.set('p1_signature_image', null);
                    },
                    switchToUpload() {
                        this.signMode = 'upload';
                        if(window.pad1) window.pad1.clear();
                    }
                 }">
                
            <div class="w-full flex flex-col md:flex-row md:items-center justify-between gap-3 md:gap-0 mb-4 px-1 select-none">
    
                <div class="flex items-center justify-between md:justify-start md:gap-3 w-full md:w-auto">
                    <label class="text-xs font-black text-gray-700 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-500 shadow-xs animate-pulse"></span>
                        <span class="tracking-tight">توقيع ومصادقة الطرف الأول</span>
                    </label>
                    
                    <span class="text-[10px] text-blue-700 font-bold bg-blue-50/50 border border-blue-100 px-2.5 py-0.5 rounded-lg truncate max-w-[140px] md:max-w-[180px]" 
                          title="{{ $party_one_name ?: 'المنشأة' }}">
                        {{ $party_one_name ?: 'المنشأة' }}
                    </span>
                </div>
            
                <div class="flex items-center bg-slate-100 p-1 rounded-xl text-xs border border-slate-200/60 w-full md:w-auto shadow-xs">
                    <button type="button" 
                            @click="switchToDraw()" 
                            :class="signMode === 'draw' ? 'bg-white text-blue-600 shadow-xs font-black' : 'text-slate-500 hover:text-slate-800 font-medium'" 
                            class="flex-1 md:flex-initial inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg transition-all duration-200">
                        <span>✏️</span>
                        <span>رسم حي</span>
                    </button>
                    
                    <button type="button" 
                            @click="switchToUpload()" 
                            :class="signMode === 'upload' ? 'bg-white text-blue-600 shadow-xs font-black' : 'text-slate-500 hover:text-slate-800 font-medium'" 
                            class="flex-1 md:flex-initial inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg transition-all duration-200">
                        <span>📁</span>
                        <span>رفع صورة</span>
                    </button>
                </div>

</div>
        
                <div class="w-full rounded-xl overflow-hidden">
                    <div x-show="signMode === 'draw'" class="bg-gray-50/40 p-2 rounded-xl border-2 border-dashed border-gray-200">
                        <div wire:ignore wire:key="container-sig-pad-1" class="border border-gray-150 rounded-xl p-1 bg-white shadow-inner">
                            <canvas id="sig-pad-1" class="w-full h-48 bg-white" style="touch-action: none;"></canvas>
                        </div>
                    </div>
        
                    <div x-show="signMode === 'upload'" class="relative group h-52">
                        <label class="flex flex-col items-center justify-center w-full h-full border-2 border-dashed border-gray-200 rounded-xl cursor-pointer bg-gray-50/40 hover:bg-blue-50/10 transition-all duration-300 overflow-hidden">
                            @if (isset($p1_signature_image) && $p1_signature_image)
                                <img src="{{ $p1_signature_image->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-contain p-4 bg-white">
                                <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="text-white text-xs font-bold bg-blue-600 px-3 py-1.5 rounded-lg shadow-sm">تعديل صورة التوقيع</span>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center text-center px-4 gap-2">
                                    <div class="w-9 h-9 rounded-xl bg-white shadow-sm flex items-center justify-center text-gray-400 group-hover:text-blue-500 transition-colors border border-gray-150">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <p class="text-xs text-gray-700 font-bold group-hover:text-blue-600 transition-colors">اضغط لرفع ملف التوقيع</p>
                                    <span class="text-[10px] text-gray-400 font-medium">يدعم الشفافية PNG أو ملفات JPG</span>
                                </div>
                            @endif
                            <input type="file" wire:model="p1_signature_image" class="hidden" accept="image/*" />
                        </label>
                    </div>
                </div>
        
                <div class="w-full flex flex-col items-center mt-2.5 min-h-[32px]">
                    <div x-show="signMode === 'draw'">
                        <button type="button" onclick="clearSignature(1)" 
                                class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold text-red-600 bg-red-50 hover:bg-red-100/80 active:bg-red-200/50 border border-red-200/40 rounded-lg transition-all duration-200" title="تصفير مساحة التوقيع الحالية">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 00-3.7-3.7 48.656 48.656 0 00-7.324 0 4.006 4.006 0 00-3.7 3.7c-.017.22-.032.441-.046.662M19.5 12l3-3m-3 3l-3-3m-12 3c0 1.232.046 2.453.138 3.662a4.006 4.006 0 003.7 3.7 48.656 48.656 0 007.324 0 4.006 4.006 0 003.7-3.7c.017-.22.032-.441.046-.662M3 12l3 3m-3-3l-3 3" />
                            </svg>
                            <span>إعادة تعيين اللوحة</span>
                        </button>
                    </div>
                    <div wire:loading wire:target="p1_signature_image" class="text-center">
                        <span class="text-[10px] text-blue-600 font-bold tracking-wide animate-pulse">🔄 جاري معالجة ورفع الصورة برمجياً...</span>
                    </div>
                    @error('p1_signature_image') <p class="text-red-500 font-bold text-[10px] mt-1 bg-red-50 px-2 py-0.5 rounded">{{ $message }}</p> @enderror
                </div>
            </div>
            
            <div class="flex flex-col items-center w-full" 
                 x-data="{ 
                    signMode: '{{ $p2_signature_image ? 'upload' : 'draw' }}',
                    switchToDraw() {
                        this.signMode = 'draw';
                        @this.set('p2_signature_image', null);
                    },
                    switchToUpload() {
                        this.signMode = 'upload';
                        if(window.pad2) window.pad2.clear();
                    }
                 }">
        
    <div class="w-full flex flex-col md:flex-row md:items-center justify-between gap-3 md:gap-0 mb-4 px-1 select-none">
    
        <div class="flex items-center justify-between md:justify-start md:gap-3 w-full md:w-auto">
            <label class="text-xs font-black text-gray-700 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-xs animate-pulse"></span>
                <span class="tracking-tight">توقيع ومصادقة الطرف الثاني</span>
            </label>
            
            <span class="text-[10px] text-emerald-700 font-bold bg-emerald-50/50 border border-emerald-100 px-2.5 py-0.5 rounded-lg truncate max-w-[140px] md:max-w-[180px]" 
                  title="{{ $party_two_name ?: 'العميل' }}">
                {{ $party_two_name ?: 'العميل' }}
            </span>
        </div>
    
        <div class="flex items-center bg-slate-100 p-1 rounded-xl text-xs border border-slate-200/60 w-full md:w-auto shadow-xs">
            <button type="button" 
                    @click="switchToDraw()" 
                    :class="signMode === 'draw' ? 'bg-white text-emerald-600 shadow-xs font-black' : 'text-slate-500 hover:text-slate-800 font-medium'" 
                    class="flex-1 md:flex-initial inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg transition-all duration-200">
                <span>✏️</span>
                <span>رسم حي</span>
            </button>
            
            <button type="button" 
                    @click="switchToUpload()" 
                    :class="signMode === 'upload' ? 'bg-white text-emerald-600 shadow-xs font-black' : 'text-slate-500 hover:text-slate-800 font-medium'" 
                    class="flex-1 md:flex-initial inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg transition-all duration-200">
                <span>📁</span>
                <span>رفع صورة</span>
            </button>
        </div>

</div>
        
                <div class="w-full rounded-xl overflow-hidden">
                    <div x-show="signMode === 'draw'" class="bg-gray-50/40 p-2 rounded-xl border-2 border-dashed border-gray-200">
                        <div wire:ignore wire:key="container-sig-pad-2" class="border border-gray-150 rounded-xl p-1 bg-white shadow-inner">
                            <canvas id="sig-pad-2" class="w-full h-48 bg-white" style="touch-action: none;"></canvas>
                        </div>
                    </div>
        
                    <div x-show="signMode === 'upload'" class="relative group h-52">
                        <label class="flex flex-col items-center justify-center w-full h-full border-2 border-dashed border-gray-200 rounded-xl cursor-pointer bg-gray-50/40 hover:bg-emerald-50/10 transition-all duration-300 overflow-hidden">
                            @if (isset($p2_signature_image) && $p2_signature_image)
                                <img src="{{ $p2_signature_image->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-contain p-4 bg-white">
                                <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="text-white text-xs font-bold bg-emerald-600 px-3 py-1.5 rounded-lg shadow-sm">تعديل صورة التوقيع</span>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center text-center px-4 gap-2">
                                    <div class="w-9 h-9 rounded-xl bg-white shadow-sm flex items-center justify-center text-gray-400 group-hover:text-emerald-500 transition-colors border border-gray-150">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <p class="text-xs text-gray-700 font-bold group-hover:text-emerald-600 transition-colors">اضغط لرفع ملف التوقيع</p>
                                    <span class="text-[10px] text-gray-400 font-medium">يدعم الشفافية PNG أو ملفات JPG</span>
                                </div>
                            @endif
                            <input type="file" wire:model="p2_signature_image" class="hidden" accept="image/*" />
                        </label>
                    </div>
                </div>
        
                <div class="w-full flex flex-col items-center mt-2.5 min-h-[32px]">
                    <div x-show="signMode === 'draw'">
                        <button type="button" onclick="clearSignature(2)" 
                                class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold text-red-600 bg-red-50 hover:bg-red-100/80 active:bg-red-200/50 border border-red-200/40 rounded-lg transition-all duration-200" title="تصفير مساحة التوقيع الحالية">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 00-3.7-3.7 48.656 48.656 0 00-7.324 0 4.006 4.006 0 00-3.7 3.7c-.017.22-.032.441-.046.662M19.5 12l3-3m-3 3l-3-3m-12 3c0 1.232.046 2.453.138 3.662a4.006 4.006 0 003.7 3.7 48.656 48.656 0 007.324 0 4.006 4.006 0 003.7-3.7c.017-.22.032-.441.046-.662M3 12l3 3m-3-3l-3 3" />
                            </svg>
                            <span>إعادة تعيين اللوحة</span>
                        </button>
                    </div>
                    <div wire:loading wire:target="p2_signature_image" class="text-center">
                        <span class="text-[10px] text-emerald-600 font-bold tracking-wide animate-pulse">🔄 جاري معالجة ورفع الصورة برمجياً...</span>
                    </div>
                    @error('p2_signature_image') <p class="text-red-500 font-bold text-[10px] mt-1 bg-red-50 px-2 py-0.5 rounded">{{ $message }}</p> @enderror
                </div>
            </div>

        </div>
    </div>
        
    <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200 flex flex-col sm:flex-row gap-3.5 shadow-xs">
        <button type="button" id="save-btn" onclick="submitFormWithSignatures(event)" 
                class="flex-1 py-3.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-extrabold text-sm md:text-base rounded-xl shadow-md hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2 tracking-wide transform hover:-translate-y-0.5 active:translate-y-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            اعتماد وحفظ وثيقة العقد نهائياً
        </button>
        
        <a href="{{ route('contracts.index') }}" 
           class="flex-1 py-3.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-250 font-bold text-sm md:text-base rounded-xl text-center shadow-xs transition-all duration-200 flex items-center justify-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            العودة لصفحة الإدارة الرئيسية
        </a>
    </div>
</div>


   @if ($errors->any())
    <div x-data="{ show: true, progress: 100 }" 
         x-init="
            let interval = setInterval(() => {
                if (progress > 0) { progress -= 1; }
            }, 50);
            setTimeout(() => { show = false; clearInterval(interval); }, 5000);
         " 
         x-show="show"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-4 md:translate-x-4 md:translate-y-0"
         x-transition:enter-end="opacity-100 translate-y-0 md:translate-x-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed bottom-5 left-5 right-5 md:left-auto md:right-5 z-[9999] max-w-sm bg-white border border-gray-100 rounded-2xl shadow-[0_10px_30px_-5px_rgba(0,0,0,0.1)] p-4 flex items-start gap-3.5 overflow-hidden select-none"
         dir="rtl">
        
        <div class="text-rose-500 bg-rose-50 p-2.5 rounded-xl shrink-0 border border-rose-100/60 animate-pulse">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"></path>
            </svg>
        </div>
        
        <div class="flex-1 text-right space-y-0.5 pt-0.5">
            <h4 class="text-xs sm:text-sm font-black text-gray-800 tracking-tight">تنبيه بالبيانات المفقودة</h4>
            <p class="text-[11px] sm:text-xs text-gray-400 font-medium leading-relaxed">يرجى مراجعة وتعبئة كافة الحقول المطلوبة والمحددة باللون الأحمر قبل الحفظ.</p>
        </div>

        <button @click="show = false" class="text-gray-300 hover:text-gray-500 transition-colors p-1 rounded-lg hover:bg-gray-50" title="إغلاق التنبيه">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-gray-50 pointer-events-none">
            <div class="h-full bg-gradient-to-l from-rose-500 to-orange-400 transition-all duration-75 ease-linear" 
                 :style="`width: ${progress}%`"></div>
        </div>
    </div>
@endif

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
     <script>
    // 1. تأمين مخازن الذاكرة العالمية الثابتة للتواقيع والملفات
    if (typeof window.fileRegistry === 'undefined') {
        window.fileRegistry = {};
    }
    if (typeof window.cachedSignatures === 'undefined') {
        window.cachedSignatures = { sig1: null, sig2: null };
    }

    document.addEventListener('livewire:navigated', () => {
        initPads(true); // إعادة بناء اللوحات بالقوة عند التنقل
        forceRenderAllActiveLists();
    });

    // الخطاف السحري لـ Livewire: الاستدعاء القوي والنهائي لحل مشكلة الـ Re-render
    document.addEventListener('livewire:init', () => {
        initPads(false);
        Livewire.hook('morph.updated', ({ el, component }) => {
            forceRenderAllActiveLists();
            
            // السر هنا: نجبر الجافاسكريبت على إعادة ربط الـ Canvas للتأكد من أنه لا يشير لعنصر ميت
            initPads(true); 
        });
    });

    // تهيئة أولية احتياطية بعد تحميل الصفحة
    setTimeout(() => { initPads(false); }, 150);

    function initPads(forceRecreate = false) {
        const canvas1 = document.getElementById('sig-pad-1');
        const canvas2 = document.getElementById('sig-pad-2');
        if (!canvas1 || !canvas2) return;

        // إذا كانت الـ Pads موجودة ولا نريد إجبار البناء، نكتفي بالاستعادة
        if (!forceRecreate && window.pad1 && window.pad2) {
            restoreSignaturesFromCache();
            return;
        }

        // تدمير الكائنات القديمة المرتبطة بـ Canvas محذوف لتنظيف الذاكرة ومنع التكرار الـ Double
        if (forceRecreate) {
            if (window.pad1) { try { window.pad1.off(); } catch(e){} }
            if (window.pad2) { try { window.pad2.off(); } catch(e){} }
        }

        const padOptions = {
            minWidth: 1.2,
            maxWidth: 2.5,
            penColor: "rgb(0, 0, 0)"
        };

        // ربط مكتبة التوقيع بالعناصر الحالية في الـ DOM
        window.pad1 = new SignaturePad(canvas1, padOptions);
        window.pad2 = new SignaturePad(canvas2, padOptions);

        // التحديث التلقائي الفوري للكاش عند نهاية كل خط يرسو عليه المستخدم
        window.pad1.addEventListener("endStroke", () => {
            window.cachedSignatures.sig1 = window.pad1.toDataURL();
        });
        window.pad2.addEventListener("endStroke", () => {
            window.cachedSignatures.sig2 = window.pad2.toDataURL();
        });

        function resizeCanvas() {
            [canvas1, canvas2].forEach(c => {
                const targetWidth = c.offsetWidth;
                const targetHeight = c.offsetHeight;

                const ctx = c.getContext("2d");
                ctx.setTransform(1, 0, 0, 1, 0, 0); // تصفير مصفوفة التحويلات تماماً
                
                c.width = targetWidth;
                c.height = targetHeight;
                
                ctx.clearRect(0, 0, c.width, c.height);
            });
            
            restoreSignaturesFromCache();
        }

        window.removeEventListener("resize", resizeCanvas);
        window.addEventListener("resize", resizeCanvas);
        
        resizeCanvas();
    }

    // دالة الاستعادة النظيفة الخالية من التداخلات والـ Ghosting
    function restoreSignaturesFromCache() {
        if (window.pad1 && window.cachedSignatures.sig1) {
            window.pad1.off(); 
            window.pad1.clear(); // مسح اللوحة داخلياً أولاً لمنع ظاهرة التوقيع المزدوج
            window.pad1.fromDataURL(window.cachedSignatures.sig1, {
                ratio: 1, 
                callback: function() { window.pad1.on(); }
            });
        }
        
        if (window.pad2 && window.cachedSignatures.sig2) {
            window.pad2.off();
            window.pad2.clear();
            window.pad2.fromDataURL(window.cachedSignatures.sig2, {
                ratio: 1,
                callback: function() { window.pad2.on(); }
            });
        }
    }

    // دالة مساعدة لتحويل الملفات المرفوعة إلى Base64
    function fileToBase64(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = () => resolve({
                name: file.name,
                type: file.type,
                size: file.size,
                base64: reader.result
            });
            reader.onerror = error => reject(error);
        });
    }

    // دالة الحفظ المركزية المؤمنة
    async function submitFormWithSignatures(e) {
        if(e) e.preventDefault(); 
        
        let data1 = (window.pad1 && !window.pad1.isEmpty()) ? window.pad1.toDataURL() : null;
        let data2 = (window.pad2 && !window.pad2.isEmpty()) ? window.pad2.toDataURL() : null;

        // حماية أفقية: التمسك بالكاش إن وجد لمنع التصفير الفجائي
        if (!data1 && window.cachedSignatures.sig1) data1 = window.cachedSignatures.sig1;
        if (!data2 && window.cachedSignatures.sig2) data2 = window.cachedSignatures.sig2;

        window.cachedSignatures.sig1 = data1;
        window.cachedSignatures.sig2 = data2;
        
        const partyOneFilesTransformed = [];
        if (window.fileRegistry['party-one-files']) {
            for (let file of window.fileRegistry['party-one-files']) {
                partyOneFilesTransformed.push(await fileToBase64(file));
            }
        }

        const partyTwoFilesTransformed = [];
        if (window.fileRegistry['party-two-files']) {
            for (let file of window.fileRegistry['party-two-files']) {
                partyTwoFilesTransformed.push(await fileToBase64(file));
            }
        }

        @this.call('save', data1, data2, partyOneFilesTransformed, partyTwoFilesTransformed);
    }

    // دالة التصفير (Clear) اليدوية
    function clearSignature(padNumber) {
        if (padNumber === 1 && window.pad1) {
            window.pad1.clear();
            window.cachedSignatures.sig1 = null; 
        } else if (padNumber === 2 && window.pad2) {
            window.pad2.clear();
            window.cachedSignatures.sig2 = null; 
        }
    }

    // ---- دالة فرض إظهار القوائم المرفوعة ومنع اختفائها بسبب الـ Validation ----
    function forceRenderAllActiveLists() {
        Object.keys(window.fileRegistry).forEach(inputId => {
            let previewId = inputId.includes('one') || inputId.includes('1') ? 'preview-one' : 'preview-two';
            let counterId = inputId.includes('one') || inputId.includes('1') ? 'counter-one' : 'counter-two';
            
            const previewContainer = document.getElementById(previewId);
            const counterBadge = document.getElementById(counterId);
            const files = window.fileRegistry[inputId] || [];

            if (previewContainer && files.length > 0) {
                previewContainer.classList.remove('hidden');
                previewContainer.style.display = 'block';
                
                if (counterBadge) {
                    counterBadge.classList.remove('hidden');
                    counterBadge.style.display = 'inline-block';
                }

                renderFileList(inputId, previewId, counterId);
                syncInputFiles(inputId);
            }
        });
    }
        
    // ---- معالجة مستندات الرفع الذكية ----
    function handleAdvancedUpload(inputId, previewId, counterId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        
        if (!window.fileRegistry[inputId]) {
            window.fileRegistry[inputId] = [];
        }
    
        if (input.files.length > 0) {
            Array.from(input.files).forEach(file => {
                const isDuplicate = window.fileRegistry[inputId].some(f => f.name === file.name && f.size === file.size);
                if (!isDuplicate) {
                    window.fileRegistry[inputId].push(file);
                }
            });
        }
    
        syncInputFiles(inputId);
        renderFileList(inputId, previewId, counterId);
    }
    
    function renderFileList(inputId, previewId, counterId) {
        const previewContainer = document.getElementById(previewId);
        const counterBadge = document.getElementById(counterId);
        if (!previewContainer) return;

        const files = window.fileRegistry[inputId] || [];
        previewContainer.innerHTML = '';
    
        if (files.length > 0) {
            previewContainer.classList.remove('hidden');
            previewContainer.style.display = 'block';
            
            if (counterBadge) {
                counterBadge.classList.remove('hidden');
                counterBadge.style.display = 'inline-block';
                counterBadge.innerText = `${files.length} ملفات`;
            }
    
            files.forEach((file, index) => {
                const fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';
                const isPdf = file.name.endsWith('.pdf');
                
                const fileRow = document.createElement('div');
                fileRow.className = "flex items-center justify-between bg-gray-50 hover:bg-gray-100/70 border border-gray-150 p-2.5 rounded-xl text-xs transition-all mb-2";
                
                fileRow.innerHTML = `
                    <div class="flex items-center gap-2.5 truncate max-w-[85%]">
                        <span class="text-base">${isPdf ? '📕' : '🖼️'}</span>
                        <div class="flex flex-col gap-0.5 truncate">
                            <span class="font-semibold text-gray-750 truncate text-right" title="${file.name}">${file.name}</span>
                            <span class="text-[10px] text-gray-400 font-mono text-right">${fileSize}</span>
                        </div>
                    </div>
                    <button type="button" onclick="removeSingleFile('${inputId}', ${index}, '${previewId}', '${counterId}')" class="w-6 h-6 flex items-center justify-center rounded-md text-gray-400 hover:bg-red-50 hover:text-red-500 transition-all font-bold" title="إزالة هذا الملف">
                        ✕
                    </button>
                `;
                previewContainer.appendChild(fileRow);
            });
        } else {
            previewContainer.classList.add('hidden');
            previewContainer.style.display = 'none';
            if (counterBadge) {
                counterBadge.classList.add('hidden');
                counterBadge.style.display = 'none';
            }
        }
    }

    function removeSingleFile(inputId, fileIndex, previewId, counterId) {
        if (window.fileRegistry[inputId]) {
            window.fileRegistry[inputId].splice(fileIndex, 1); 
            syncInputFiles(inputId); 
            renderFileList(inputId, previewId, counterId); 
        }
    }
    
    function syncInputFiles(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const dataTransfer = new DataTransfer();
        
        if (window.fileRegistry[inputId]) {
            window.fileRegistry[inputId].forEach(file => dataTransfer.items.add(file));
        }
        
        input.files = dataTransfer.files; 
    }
    // date | time
    
    function updateDateTime() {
        const now = new Date();

        // 1. تنسيق التاريخ الميلادي الرقمي (YYYY/MM/DD)
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        document.getElementById('gregorian-date').innerText = `${year}/${month}/${day}`;

        // 2. تحويل وتنسيق التاريخ الهجري بدقة بناءً على الإعدادات الإقليمية للمتصفح
        const hijriFormatter = new Intl.DateTimeFormat('ar-SA-u-ca-islamic-umalqura', {
            year: 'numeric',
            month: 'numeric',
            day: 'numeric'
        });
        // استخراج الأرقام فقط وتنسيقها بـ YYYY/MM/DD هـ
        const hijriParts = hijriFormatter.format(now).replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));
        const cleanHijri = hijriParts.split(' ')[0].split('/').reverse().join('/');
        document.getElementById('hijri-date').innerText = `هـ ${cleanHijri}`;

        // 3. تنسيق الوقت (الساعة:الدقيقة مساءً/صباحاً)
        let hours = now.getHours();
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const ampm = hours >= 12 ? 'مساءً' : 'صباحاً';
        hours = hours % 12;
        hours = hours ? hours : 12; // الساعة 0 تصبح 12
        const strHours = String(hours).padStart(2, '0');
        
        document.getElementById('current-time').innerText = `${strHours}:${minutes} ${ampm}`;
    }

    // التشغيل فور تحميل الصفحة
    document.addEventListener('DOMContentLoaded', updateDateTime);
</script>
</div>