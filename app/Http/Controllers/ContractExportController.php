<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Mpdf\Mpdf;

class ContractExportController extends Controller
{
         public function exportPdf($id)
        {
            // ... جلب بيانات العقد الخاص بك ...
        
            // إعداد مسار مجلد الخطوط الذي أنشأناه تلقائياً
            $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
            $fontDirs = $defaultConfig['fontDir'];
        
            $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
            $fontData = $defaultFontConfig['fontdata'];
        
            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 15,
                'margin_bottom' => 15,
                
                // تفعيل الإعدادات الأساسية للغة العربية
                'autoArabic' => true,
                'autoScriptToLang' => true,
                'autoLangToFont' => true,
        
                // دمج مسار الخطوط الجديد
                'fontDir' => array_merge($fontDirs, [
                    public_path('fonts'),
                ]),
                'fontdata' => array_merge($fontData, [
                    'cairo' => [
                        'R' => 'Cairo-Regular.ttf',
                        'B' => 'Cairo-Bold.ttf',
                        'useOTL' => 0xFF, // 🌟 أهم كود لدمج الحروف العربية ومنع ظهور المربعات
                        'useKashida' => 75
                    ]
                ]),
                'default_font' => 'cairo' // تعيين خط القاهرة كخط افتراضي للمستند
            ]);
        
            $mpdf->SetDirectionality('rtl');
        
            // ... كود رندرة الـ HTML والـ Output ...
        }
}