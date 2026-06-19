<?php

namespace App\Livewire;

use App\Models\Contract;
use App\Models\ContractItem;
use Livewire\Component;
use Livewire\WithFileUploads; 
use Illuminate\Support\Facades\Storage;

class ContractEdit extends Component
{
    use WithFileUploads; 

    public Contract $contract;

    // بيانات العقد الأساسية
    public $subject, $city, $contract_number, $contract_date, $start_date;

    // بيانات الطرف الأول
    public $party_one_name, $p1_unified_id, $p1_cr_date, $p1_address, $p1_email, $p1_phone, $p1_representative;
    
    // بيانات الطرف الثاني
    public $party_two_name, $p2_unified_id, $p2_cr_date, $p2_address, $p2_email, $p2_phone, $p2_representative;

    // مصفوفة البنود الديناميكية
    public $items = [];
    
    // خصائص الشعار
    public $logo; 
    public $existing_logo; 

    protected $rules = [
        'subject' => 'required|string|max:255',
        'city' => 'required|string|max:100',
        'contract_date' => 'required|date',
        'start_date' => 'required|date',
        'logo' => 'nullable|image|max:2048', 
        
        'party_one_name' => 'required|string|max:255',
        'p1_unified_id' => 'required|string|max:50',
        'p1_cr_date' => 'nullable|date',
        'p1_address' => 'required|string|max:255',
        'p1_email' => 'nullable|email|max:255',
        'p1_phone' => 'required|string|max:20',
        'p1_representative' => 'required|string|max:255',

        'party_two_name' => 'required|string|max:255',
        'p2_unified_id' => 'required|string|max:50',
        'p2_cr_date' => 'nullable|date',
        'p2_address' => 'required|string|max:255',
        'p2_email' => 'nullable|email|max:255',
        'p2_phone' => 'required|string|max:20',
        'p2_representative' => 'required|string|max:255',

        'items.*.clause_title' => 'nullable|string|max:255',
        'items.*.clause_text' => 'required|string',
    ];

    public function mount(Contract $contract)
    {
        $this->contract = $contract;
        $this->subject = $contract->subject;
        $this->city = $contract->city;
        $this->contract_number = $contract->contract_number;
        $this->contract_date = $contract->contract_date;
        $this->start_date = $contract->start_date;
        $this->existing_logo = $contract->p1_logo_path;

        $this->party_one_name = $contract->party_one_name;
        $this->p1_unified_id = $contract->p1_unified_id;
        $this->p1_cr_date = $contract->p1_cr_date;
        $this->p1_address = $contract->p1_address;
        $this->p1_email = $contract->p1_email;
        $this->p1_phone = $contract->p1_phone;
        $this->p1_representative = $contract->p1_representative;

        $this->party_two_name = $contract->party_two_name;
        $this->p2_unified_id = $contract->p2_unified_id;
        $this->p2_cr_date = $contract->p2_cr_date;
        $this->p2_address = $contract->p2_address;
        $this->p2_email = $contract->p2_email;
        $this->p2_phone = $contract->p2_phone;
        $this->p2_representative = $contract->p2_representative;

        // جلب البنود بشكل طبيعي وعادي جداً بدون فرز معقد
        $this->items = $contract->items()->get()->map(function ($item) {
            // للتنظيف: إذا كان الاسم المخزن يبدأ بكلمة "البند" نتركه فارغاً ليعتمد التسمية التلقائية الحالية
            $isDefault = str_contains($item->item_title, 'البند');
            return [
                'clause_title' => $isDefault ? '' : $item->item_title,
                'clause_text' => $item->item_content,
            ];
        })->toArray();

        if (empty($this->items)) {
            $this->addItem();
        }
    }

    // إضافة بند فارغ تقليدي جداً بدون حقن نصوص مسبقة
    public function addItem()
    {
        $this->items[] = [
            'clause_title' => '',
            'clause_text' => '',
        ];
    }

    // حذف البند وإعادة فهرسة المصفوفة عادياً
    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items); // الحفاظ على ترتيب المفاتيح متسلسلاً 0, 1, 2
    }
    
    // تحريك البند للأعلى
    public function moveUp($index)
    {
        // التأكد من أن البند ليس الأول في المصفوفة
        if ($index > 0) {
            $temp = $this->items[$index];
            $this->items[$index] = $this->items[$index - 1];
            $this->items[$index - 1] = $temp;
            
            // إعادة ترتيب فهارس المصفوفة لضمان استقرار Livewire
            $this->items = array_values($this->items);
        }
    }

    // تحريك البند لأسفل بطريقة تقليدية
    public function moveDown($index)
    {
        if ($index < count($this->items) - 1) {
            $temp = $this->items[$index];
            $this->items[$index] = $this->items[$index + 1];
            $this->items[$index + 1] = $temp;
            
            $this->items = array_values($this->items);
        }
    }

    public function save()
    {
        $this->validate();
    
        $logoPath = $this->existing_logo;
    
        if ($this->logo && is_object($this->logo)) {
            if ($this->existing_logo) {
                $cleanPath = basename($this->existing_logo);
                Storage::disk('public')->delete('logs/' . $cleanPath);
                @unlink('/home/u466510446/domains/arin-fuel.com/public_html/storage/logs/' . $cleanPath);
            }
    
            $fileName = time() . '_' . $this->logo->getClientOriginalName();
            $logoPath = $this->logo->storeAs('logs', $fileName, 'public');
    
            $sourcePath = storage_path('app/public/logs/' . $fileName);
            $destinationPath = '/home/u466510446/domains/arin-fuel.com/public_html/storage/logs/' . $fileName;
    
            if (!file_exists('/home/u466510446/domains/arin-fuel.com/public_html/storage/logs')) {
                mkdir('/home/u466510446/domains/arin-fuel.com/public_html/storage/logs', 0755, true);
            }
    
            if (file_exists($sourcePath)) {
                copy($sourcePath, $destinationPath);
            }
            
            $this->existing_logo = $logoPath;
            $this->logo = null;
        }

        // تحديث بيانات العقد الأساسية والأطراف
        $this->contract->update([
            'subject' => $this->subject,
            'city' => $this->city,
            'contract_date' => $this->contract_date,
            'start_date' => $this->start_date,
            'p1_logo_path' => $logoPath,
            
            'party_one_name' => $this->party_one_name,
            'p1_unified_id' => $this->p1_unified_id,
            'p1_cr_date' => $this->p1_cr_date,
            'p1_address' => $this->p1_address,
            'p1_email' => $this->p1_email,
            'p1_phone' => $this->p1_phone,
            'p1_representative' => $this->p1_representative,

            'party_two_name' => $this->party_two_name,
            'p2_unified_id' => $this->p2_unified_id,
            'p2_cr_date' => $this->p2_cr_date,
            'p2_address' => $this->p2_address,
            'p2_email' => $this->p2_email,
            'p2_phone' => $this->p2_phone,
            'p2_representative' => $this->p2_representative,
        ]);

        // مصفوفة الترقيم اللفظي العربي وقت الحفظ الفعلي فقط
        $arabicNumbers = [
            1 => 'الأول', 2 => 'الثاني', 3 => 'الثالث', 4 => 'الرابع', 5 => 'الخامس',
            6 => 'السادس', 7 => 'السابع', 8 => 'الثامن', 9 => 'التاسع', 10 => 'العاشر',
            11 => 'الحادي عشر', 12 => 'الثاني عشر', 13 => 'الثالث عشر', 14 => 'الرابع عشر', 15 => 'الخامس عشر'
        ];

        // تفريغ البنود القديمة لمنع التكرار والحفظ النظيف العادي
        $this->contract->items()->delete();
        
        // إعادة ترتيب مصفوفة البنود لضمان تسلسل نقي يبدأ من 0
        $orderedItems = array_values($this->items);
        
        foreach ($orderedItems as $index => $item) {
            $order = $index + 1; // الرقم التسلسلي الصافي (1, 2, 3...)
            $termWord = $arabicNumbers[$order] ?? $order;

            // آلية الحفظ العادية: إذا كتب المستخدم عنوان مخصص نحفظه، وإذا تركه فارغاً نضع المسمى اللفظي التسلسلي الحالي
            $finalTitle = !empty($item['clause_title']) ? trim($item['clause_title']) : "البند " . $termWord;
        
            $this->contract->items()->create([
                'item_title'   => $finalTitle,
                'item_content' => $item['clause_text'] ?? '',
                'row_order'    => $order // ينزل في قاعدة البيانات متسلسلاً بشكل طبيعي
            ]);
        }

        session()->flash('success', 'تم تحديث العقد وبنوده وتفاصيل الأطراف بنجاح.');
        return redirect()->route('contracts.index');
    }

    public function deleteContract()
    {
        $this->contract->items()->delete();
        $this->contract->delete();
        session()->flash('success', 'تم حذف العقد وكافة تفاصيله نهائياً.');
        return redirect()->route('contracts.index');
    }

    public function render()
    {
        return view('livewire.contract-edit');
    }
}