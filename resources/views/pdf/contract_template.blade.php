<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <style>
       html, body, p, div, span, td, th, table, tr, h1, h2, h3, h4, h5, h6 {
                font-family: 'cairo', sans-serif !important;
            }
    
            body {
                direction: rtl;
                text-align: right;
                color: #1e293b;
                background-color: transparent; /* جعل الخلفية مرنة لترث لون الصفحة الافتراضي */
            }
    
            /* 🔒 الحل النهائي لتطابق خلفية التوقيع مع الصفحة */
            .signature-box {
                background: transparent !important;
                background-color: transparent !important;
                border: none !important; /* إزالة الحدود المنقطة تماماً في الـ PDF */
                height: 110px;
                text-align: center;
                width: 100%;
            }
    
            .signature-img {
                max-height: 90px;
                max-width: 180px;
                display: inline-block;
                vertical-align: middle;
                background: transparent !important;
                background-color: transparent !important;
            }
     
            
    
            /* تنسيقات الهيدر والترويسة */
            .header { 
                border-bottom: 2px solid #0f172a; 
                padding-bottom: 12px; 
                margin-bottom: 25px; 
            }
            
            .section-title { 
                font-size: 14px; 
                font-weight: bold; 
                color: #0f172a;
                background: #f8fafc; 
                padding: 8px 14px; 
                border-right: 4px solid #1e40af; 
                margin-bottom: 15px;
            }
    
            /* الحاوية الموحدة لبيانات التواصل */
            .unified-container {
                width: 100%;
                border: 1px solid #e2e8f0;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            
            .unified-container td {
                padding: 12px;
                border: 1px solid #e2e8f0;
                vertical-align: top;
            }
    
            /* الجداول الداخلية لبيانات التواصل */
            .inner-data-table {
                width: 100%;
                border-collapse: collapse;
            }
            
            .inner-data-table td {
                padding: 6px 4px;
                border: none !important;
                font-size: 13px;
            }
            
            .inner-data-table td.label-text {
                color: #475569;
                font-weight: bold;
                width: 35%;
            }
            
            .inner-data-table td.value-text {
                color: #0f172a;
                width: 65%;
            }
    
            /* جدول المواد والأحكام القانونية */
            .clauses-table {
                width: 100%;
                border-collapse: collapse;
                border: 1px solid #e2e8f0;
                margin-bottom: 25px;
            }
            
            .clause-row {
                page-break-inside: avoid;
            }
            
            .clause-meta-td {
                width: 22%;
                padding: 15px 12px;
                background-color: #f8fafc;
                border-left: 1px solid #e2e8f0;
                border-bottom: 1px solid #e2e8f0;
                vertical-align: top;
            }
            
            .clause-number {
                font-size: 14px;
                font-weight: bold;
                color: #1e40af;
                margin: 0 0 4px 0;
            }
            
            .clause-word {
                font-size: 12px;
                color: #64748b;
                margin: 0;
            }
            
            .clause-content-td {
                width: 78%;
                padding: 15px 18px;
                border-bottom: 1px solid #e2e8f0;
                vertical-align: top;
            }
            
            .clause-title {
                font-size: 14px;
                font-weight: bold;
                color: #0f172a;
                margin: 0 0 8px 0;
            }
            
            .clause-text {
                font-size: 13.5px;
                color: #334155;
                margin: 0;
                text-align: justify;
            }
    
            /* جدول التواقيع والاعتمادات الرسمية */
            .signatures-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }
            
            .signatures-table td {
                width: 50%;
                vertical-align: top;
                padding: 10px 15px;
            }
            
            /* صندوق شفاف بالكامل لمنع ظهور أي لون مغاير لخلفية الصفحة */
            .signature-box {
                background: transparent !important;
                background-color: transparent !important;
                border: none !important;
                height: 110px;
                margin-top: 10px;
                text-align: center;
            }
            
            .signature-img {
                max-height: 90px;
                max-width: 180px;
                margin-top: 10px;
                display: inline-block;
                background: transparent !important;
            }
    </style>
</head>
<body>

   <div class="header">
    <table style="width: 100%; border-collapse: collapse; direction: rtl;">
        <tr>
            <td style="width: 25%; text-align: right; vertical-align: middle;">
                @if(isset($contract->p1_logo_path) && $contract->p1_logo_path)
                    <img src="{{ Storage::url($contract->p1_logo_path) }}" style="max-height: 70px; max-width: 130px; object-fit: contain;">
                @endif
            </td>

            <td style="width: 50%; text-align: center; vertical-align: middle; padding: 0 10px;">
                <!--<h1 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; line-height: 1.3; text-align: center;">-->
                <!--    {{ $contract->subject }}-->
                <!--</h1>-->
                
                <table style="width: 85%; margin: 0 auto; border-collapse: collapse; border: 1px solid #e2e8f0; background: #ffffff; border-radius: 8px;" cellpadding="4">
                    <tbody>
                         <tr>
                            <td style="text-align: right; font-size: 10px; color: #475569; font-weight: bold; border-bottom: 1px solid #f1f5f9; padding-right: 8px;">عنوان العقد :</td>
                            <td style="text-align: left; font-size: 11px; font-weight: bold; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-left: 8px;">
                                <h1 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; line-height: 1.3; text-align: center;">
                                {{ $contract->subject }}
                            </h1>
                </td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 10px; color: #475569; font-weight: bold; border-bottom: 1px solid #f1f5f9; padding-right: 8px;">رقم العقد:</td>
                            <td style="text-align: left; font-size: 11px; font-weight: bold; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-left: 8px;">{{ $contract->contract_number }}</td>
                        </tr>
                        
                        <tr>
                            <td style="text-align: right; font-size: 10px; color: #475569; font-weight: bold; border-bottom: 1px solid #f1f5f9; padding-right: 8px;">تاريخ التحرير:</td>
                            <td style="text-align: left; font-size: 10px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-left: 8px;">{{ $contract->contract_date }}م</td>
                        </tr>
                        <tr>
                            <td style="text-align: right; font-size: 10px; color: #475569; font-weight: bold; padding-right: 8px;">المدينة:</td>
                            <td style="text-align: left; font-size: 10px; color: #0f172a; padding-left: 8px;">{{ $contract->city }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>

            <td style="width: 25%; text-align: left; vertical-align: middle;">
                @if(isset($contract->p2_logo_path) && $contract->p2_logo_path)
                    <img src="{{ Storage::url($contract->p2_logo_path) }}" style="max-height: 70px; max-width: 130px; object-fit: contain;">
                @endif
            </td>
        </tr>
    </table>
</div>

    <br>

    <div class="section">
        <div class="section-title">أطراف العقد وبيانات التواصل</div>
        <table class="unified-container">
            <tr>
                <td style="width: 50%;">
                    <table class="inner-data-table">
                        <tr><td class="label-text">الطرف الأول:</td><td class="value-text" style="font-weight: bold; color: #1e40af;">{{ $contract->party_one_name }}</td></tr>
                        <tr><td class="label-text">الرقم الموحد:</td><td class="value-text">{{ $contract->p1_unified_id }}</td></tr>
                        <tr><td class="label-text">تاريخ السجل:</td><td class="value-text">{{ $contract->p1_cr_date }}</td></tr>
                        <tr><td class="label-text">البريد الإلكتروني:</td><td class="value-text" style="font-size: 12px;">{{ $contract->p1_email }}</td></tr>
                        <tr><td class="label-text">هاتف التواصل:</td><td class="value-text">{{ $contract->p1_phone }}</td></tr>
                        <tr><td class="label-text">العنوان الوطني:</td><td class="value-text">{{ $contract->p1_address }}</td></tr>
                        <tr><td class="label-text">الممثل النظامي:</td><td class="value-text">{{ $contract->p1_representative }}</td></tr>
                    </table>
                </td>

                <td style="width: 50%;">
                    <table class="inner-data-table">
                        <tr><td class="label-text">الطرف الثاني:</td><td class="value-text" style="font-weight: bold; color: #1e40af;">{{ $contract->party_two_name }}</td></tr>
                        <tr><td class="label-text">الرقم الموحد:</td><td class="value-text">{{ $contract->p2_unified_id }}</td></tr>
                        <tr><td class="label-text">تاريخ السجل:</td><td class="value-text">{{ $contract->p2_cr_date }}</td></tr>
                        <tr><td class="label-text">البريد الإلكتروني:</td><td class="value-text" style="font-size: 12px;">{{ $contract->p2_email }}</td></tr>
                        <tr><td class="label-text">هاتف التواصل:</td><td class="value-text">{{ $contract->p2_phone }}</td></tr>
                        <tr><td class="label-text">العنوان الوطني:</td><td class="value-text">{{ $contract->p2_address }}</td></tr>
                        <tr><td class="label-text">الممثل النظامي:</td><td class="value-text">{{ $contract->p2_representative }}</td></tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
    
   <div class="section">
        <p style="font-size: 14px; color: #1e293b; line-height: 1.8; text-align: justify; margin: 0 0 15px 0;">
            إنه في يوم <strong>{{ \Carbon\Carbon::parse($contract->contract_date)->locale('ar')->translatedFormat('l') }}</strong>
            الموافق <strong>{{ $contract->contract_date }}م</strong>، بمدينة <strong>{{ $contract->city }}</strong>، تم الاتفاق والتعاقد بين كل من:
        </p>
        
        <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; margin-bottom: 15px; border-radius: 6px;">
            <div style="margin-bottom: 10px; font-size: 13.5px; color: #1e293b; line-height: 1.6;">
                <strong>1. الطرف الأول:</strong> <span>{{ $contract->party_one_name }}</span>، 
                @if($contract->p1_unified_id) برقم موحد/سجل تجاري: <strong>{{ $contract->p1_unified_id }}</strong>، @endif
                ومقرها العنوان الوطني: <span>{{ $contract->p1_address }}</span>، ويمثلها في التوقيع السيد/ <span>{{ $contract->p1_representative }}</span>.
            </div>
        
            <div style="font-size: 13.5px; color: #1e293b; line-height: 1.6;">
                <strong>2. الطرف الثاني:</strong> <span>{{ $contract->party_two_name }}</span>، 
                @if($contract->p2_unified_id) برقم موحد/سجل تجاري: <strong>{{ $contract->p2_unified_id }}</strong>، @endif
                ومقرها العنوان الوطني: <span>{{ $contract->p2_address }}</span>، ويمثلها في التوقيع السيد/ <span>{{ $contract->p2_representative }}</span>.
            </div>
        </div>
        
        <table style="border-collapse: collapse; margin-bottom: 15px; width: 100%;">
            <tr>
                <td style="border: 1px solid #1e40af; padding: 10px 14px; background-color: #eff6ff; font-size: 13px; color: #1e3a8a; border-radius: 4px;">
                    <strong>تاريخ سريان العقد:</strong> يبدأ العمل بهذا العقد ويعد نافذاً اعتبارا من تاريخ <strong>{{ $contract->start_date }}م</strong>.
                </td>
            </tr>
        </table>

            @if($contract->subject == 'عقد خدمة محددة' || $contract->contract_template_id == 2) 
            <p style="font-size: 14px; color: #1e293b; line-height: 1.8; text-align: justify; margin-top: 15px; margin-bottom: 0;">
                <strong>التمهيد:</strong> نظرًا لرغبة الطرف الأول في تسويق خدماته القانونية النظامية وما يتمتع به من خبرة ومؤهلات مهنية مرخصة ورغبة الطرف الثاني في تقديم خدمات التسويق الاحترافي فقد اتفق الطرفان وهما بكامل الأهلية المعتبرة شرعًا ونظامًا على ما يلي، ويُعد هذا التمهيد جزءًا لا يتجزأ من هذه الاتفاقية ومكمّلًا لها.
            </p>
        @else
            <p style="font-size: 14px; color: #1e293b; line-height: 1.8; text-align: justify; margin-top: 15px; margin-bottom: 0;">
                وقد أقر الطرفان بكامل أهليتهما المعتبرة شرعاً ونظاماً للتصرف والتعاقد، واتفقا على الالتزام بالبنود والشروط الآتية:
            </p>
        @endif
</div>

    <div class="section">
        <div class="section-title">بنود وأحكام الاتفاقية</div>
        
        <table class="clauses-table">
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

                <tr class="clause-row">
                    <td class="clause-meta-td">
                        <h5 class="clause-number">المادة ({{ $index + 1 }})</h5>
                        <p class="clause-word">البند {{ $currentTerm }}</p>
                    </td>
                    
                    <td class="clause-content-td">
                        @if(!empty($title))
                            <h4 class="clause-title">{{ $title }}</h4>
                        @endif
                        <p class="clause-text">{!! nl2br(e($content)) !!}</p>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" style="padding: 25px; text-align: center; color: #94a3b8; font-style: italic; font-size: 13.5px;">
                        لم يتم تضمين أي بنود أو أحكام في مسودة هذا العقد.
                    </td>
                </tr>
            @endforelse
        </table>
    </div>

    <div class="section" style="page-break-inside: avoid; margin-top: 20px;">
        <div class="section-title">اعتماد وتوقيع الأطراف</div>
        
        <table class="signatures-table">
            <tr>
                <td>
                    <strong style="color: #0f172a; font-size: 13.5px; margin-bottom: 20px;">الطرف الأول</strong><br>
                    <span style="color: black; font-size: 13.5px; display: block; margin-bottom: 10px;">{{ $contract->party_one_name }}</span>
                    
                    <div class="signature-box">
                        @if(!empty($contract->party_one_signature))
                            @if(\Illuminate\Support\Str::startsWith($contract->party_one_signature, 'data:image'))
                                <img src="{{ $contract->party_one_signature }}" class="signature-img">
                            @else
                                <img src="{{ '/home/u466510446/domains/arin-fuel.com/public_html/storage/' . $contract->party_one_signature }}" class="signature-img">
                            @endif
                        @endif
                    </div>
                </td>

                <td>
                    <strong style="color: #0f172a; font-size: 13.5px; margin-bottom: 20px;">الطرف الثاني</strong><br>
                    <span style="color: black; font-size: 13.5px; display: block; margin-bottom: 10px;">{{ $contract->party_two_name }}</span>
                    
                    <div class="signature-box">
                        @if(!empty($contract->party_two_signature))
                            @if(\Illuminate\Support\Str::startsWith($contract->party_two_signature, 'data:image'))
                                <img src="{{ $contract->party_two_signature }}" class="signature-img">
                            @else
                                <img src="{{ '/home/u466510446/domains/arin-fuel.com/public_html/storage/' . $contract->party_two_signature }}" class="signature-img">
                            @endif
                        @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>