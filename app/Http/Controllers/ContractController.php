<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Mpdf\Mpdf; // تأكد من تثبيت المكتبة عبر composer
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ContractController extends Controller
{
    /**
     * عرض صفحة الإدارة (التي تحتوي على مكون Livewire)
     */
    public function index()
    {
        return view('contracts.index');
    }

    /**
     * عرض تفاصيل عقد محدد
     */
   public function show($id)
    {
        // جلب العقد مع البنود التابعة له لحمايته من مشكلة الـ N+1 Query
        $contract = Contract::with('items')->findOrFail($id);
        return view('contracts.show', compact('contract'));
    }
    public function create()
    {
        // تأكد من أن هذا الملف موجود في resources/views/contracts/create.blade.php
        return view('contracts.create'); 
    }
    public function edit($id)
    {
        // جلب بيانات العقد مع البنود لضمان السرعة، أو رمي خطأ 404 إذا لم يكن موجوداً
        $contract = Contract::findOrFail($id);

        // التوجيه لملف الواجهة المباشر حسب هيكل مجلداتك
        return view('contracts.edit', compact('contract'));
    }

   public function download($id)
    {
        // 1. جلب بيانات العقد مع البنود التابعة له
        $contract = Contract::with('items')->findOrFail($id);
    
        // 2. إعداد مكتبة Mpdf مع دعم اللغة العربية والوصول للملفات المحلية
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
            'autoArabic' => true,
            'allow_local_file_access' => true
        ]);
    
        $mpdf->SetDirectionality('rtl');
        
        // 3. جلب محتوى الـ Blade وتحويله لـ HTML
        $html = view('pdf.contract_template', compact('contract'))->render();
        
        $mpdf->WriteHTML($html);
    
        // 4. تفعيل ميزة الـ UI/UX الذكية:
        // إذا كان الرابط يحتوي على محدد التنزيل (?download=1) نقوم بالتحميل المباشر "D"
        if (request()->has('download')) {
            return $mpdf->Output("Contract_" . $contract->contract_number . ".pdf", "D");
        }
    
        // الوضع الافتراضي عند المعاينة أو الطباعة: العرض المباشر "I" بداخل المتصفح
        return $mpdf->Output("Contract_" . $contract->contract_number . ".pdf", "I");
    }

    /**
     * تصدير العقد إلى ملف PDF باستخدام mPDF
     */
    public function export($id)
    {
        $contract = Contract::with('items')->findOrFail($id);

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
            'autoArabic' => true,
            'allow_local_file_access' => true
        ]);

        $mpdf->SetDirectionality('rtl');
        
        // جلب محتوى الـ Blade وتحويله لـ HTML
        $html = view('pdf.contract_template', compact('contract'))->render();
        
        $mpdf->WriteHTML($html);

        // تحميل الملف باسم العقد
        return $mpdf->Output("Contract_" . $contract->contract_number . ".pdf", "D");
    }

    /**
     * حذف العقد (إذا كنت لا تستخدم الحذف عبر Livewire)
     */
    public function destroy(Contract $contract)
    {
        $contract->delete();
        return redirect()->route('contracts.index')->with('success', 'تم حذف العقد بنجاح');
    }
    

}   