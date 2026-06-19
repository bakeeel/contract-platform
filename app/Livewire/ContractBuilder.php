<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads; 
use App\Models\Contract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContractBuilder extends Component
{
    use WithFileUploads; 

    public $p1_logo, $p2_logo; 
    public $p1_signature_image;
    public $p2_signature_image;
    
    public $signature1 = null;
    public $signature2 = null;
    public $subjects = ['عقد تعاون', 'عقد سنوي', 'عقد خدمة محددة'];
    public $selectedSubject = '';
    public $isManualSubject = false;

    public $subject, $city, $selectedCity = '', $isManualCity = false, $contract_date, $start_date;
    
    // بيانات الطرف الأول
    public $party_one_name, $p1_unified_id, $p1_cr_date, $p1_address, $p1_email, $p1_phone, $p1_representative;
    
    // بيانات الطرف الثاني
    public $party_two_name, $p2_unified_id, $p2_cr_date, $p2_address, $p2_email, $p2_phone, $p2_representative;
    
    // تأمين مصفوفة البنود بهيكلية واضحة
    public $items = []; 
    public $cities = ['الرياض', 'جدة', 'مكة المكرمة', 'المدينة المنورة', 'الدمام', 'الخبر', 'أبها', 'تبوك', 'جازان'];
    public $contract_duration_value;
    public $contract_duration_type = 'years';
    
    public $suggestedTemplates = [
        ['title' => 'موضوع الاتفاقية', 'content' => "يقوم الطرف الثاني بتقديم خدمات التسويق للطرف الأول بهدف الترويج لخدماته القانونية واستقطاب العملاء المحتملين وذلك عبر الوسائل التسويقية المشروعة التي يراها مناسبة، دون أن يشمل ذلك تقديم أي استشارة أو رأي قانوني وبما لا يخالف الأنظمة المعمول بها في المملكة العربية السعودية."],
        ['title' => 'نطاق خدمات التسويق', 'content' => "تشمل خدمات التسويق –على سبيل المثال لا الحصر– ما يلي:\n• التسويق الرقمي والإعلاني.\n• الإحالات التسويقية للعملاء المحتملين.\n• التعريف بخدمات المكتب ومجالات اختصاصه.\nولا يترتب على هذه الخدمات أي التزام بتحقيق عدد معين من العملاء أو القضايا."],
        ['title' => 'أتعاب التسويق', 'content' => "اتفق الطرفان على أن تكون أتعاب الطرف الثاني نسبة (10%) عشرة بالمائة من قيمة الأتعاب المتفق عليها في عقد القضية أو الخدمة القانونية.\n• يشترط لاستحقاق النسبة أن يكون التعاقد مع العميل نتيجة مباشرة لجهود الطرف الثاني المثبتة.\n• لا يستحق الطرف الثاني أي أتعاب عن القضايا أو العملاء غير الناتجين عن جهوده التسويقية."],
        ['title' => 'آلية الاستحقاق والسداد', 'content' => "تستحق أتعاب الطرف الثاني بعد توقيع عقد القضية واستلام الطرف الأول للأتعاب من العميل فعليًا.\n• يتم احتساب النسبة على إجمالي قيمة الأتعاب المحددة في العقد المبرم مع العميل.\n• يلتزم الطرف الأول بالسداد خلال مدة لا يتجاوز (……) أيام عمل من تاريخ الاستلام.\n• في حال التأخير دون مبرر نظامي يحق للطرف الثاني المطالبة بالسداد دون الإخلال بحقه النظامي."],
        ['title' => 'عدم الضمان', 'content' => "يقر الطرفان بأن خدمات التسويق هي بذل عناية وليس التزامًا بتحقيق نتيجة ولا يضمن الطرف الثاني إبرام أي عقد أو تحقيق أي دخل للطرف الأول."],
        ['title' => 'التزامات الطرف الثاني', 'content' => "يلتزم الطرف الثاني بما يلي:\n• الالتزام بالأنظمة واللوائح المهنية والإعلانية.\n• عدم تمثيل الطرف الأول قانونيًا أو التحدث باسمه قانونيًا.\n• عدم تقديم أي وعود أو التزامات للعميل نيابة عن الطرف الأول.\n• المحافظة على سمعة المكتب ومكانته المهنية."],
        ['title' => 'التزامات الطرف الأول', 'content' => "يلتزم الطرف الأول بما يلي:\n• تزويد الطرف الثاني بالمعلومات الصحيحة للتسويق.\n• سداد المستحقات في مواعيدها.\n• تحمل المسؤولية الكاملة عن الخدمات القانونية المقدمة للعملاء."],
        ['title' => 'السرية وحماية البيانات', 'content' => "يلتزم الطرفان بالمحافظة على سرية جميع البيانات والمعلومات بما في ذلك بيانات العملاء وعدم استخدامها إلا لأغراض هذه الاتفاقية، ويستمر هذا الالتزام حتى بعد انتهاء الاتفاقية."],
        ['title' => 'الملكية الفكرية', 'content' => "جميع العلامات التجارية والمحتوى القانوني والمستندات الخاصة بالطرف الأول تبقى ملكًا حصريًا له، ولا يجوز للطرف الثاني استخدامها خارج نطاق هذه الاتفاقية."],
        ['title' => 'العلاقة بين الطرفين', 'content' => "لا تنشئ هذه الاتفاقية أي علاقة شراكة أو وكالة أو عمل، ويقتصر الالتزام على ما ورد فيها فقط."],
        ['title' => 'القوة القاهرة', 'content' => "لا يُعد أي من الطرفين مسؤولًا عن الإخلال بالتزاماته إذا كان ذلك نتيجة قوة قاهرة خارجة عن الإرادة."],
        ['title' => 'الإنهاء', 'content' => "يجوز لأي من الطرفين إنهاء الاتفاقية بإشعار كتابي مدته (……) يومًا.\n• لا يؤثر الإنهاء على الحقوق المالية المستحقة قبل تاريخ الإنهاء."],
        ['title' => 'القانون والاختصاص', 'content' => "تخضع هذه الاتفاقية لأنظمة وقوانين المملكة العربية السعودية، ويكون الاختصاص القضائي للمحاكم المختصة."],
        ['title' => 'أحكام ختامية', 'content' => "لا يجوز تعديل هذه الاتفاقية إلا بموجب ملحق كتابي موقع من الطرفين.\nحررت هذه الاتفاقية من نسختين أصليتين بيد كل طرف نسخة للعمل بموجبها."]
    ];

    // قواعد تحقق صارمة للبنية التكرارية لمنع الانهيار أثناء التحديث التلقائي
    protected $rules = [
        'items.*.title' => 'required|string',
        'items.*.content' => 'required|string',
    ];

    public $listeners = ['addSuggestedTemplate'];

    public function mount()
    {
        $this->contract_date = now()->format('Y-m-d');
        // شحن العنصر الأول عند الإقلاع فقط إذا كانت المصفوفة فارغة
        if (empty($this->items)) {
            $this->items = [
                ['title' => '', 'content' => '']
            ];
        }
    }

    public function addItem()
    {
        // إضافة البند الجديد دون المساس بالفهارس القديمة أو محتوياتها
        $this->items[] = ['title' => '', 'content' => ''];
    }

    public function addSuggestedTemplate($index)
    {
        if (!isset($this->suggestedTemplates[$index])) {
            return;
        }
    
        $template = $this->suggestedTemplates[$index];
    
        // التحقق من عدم التكرار
        foreach ($this->items as $item) {
            if (isset($item['title']) && $item['title'] === $template['title']) {
                return;
            }
        }
    
        // إذا كان البند التلقائي الأول فارغاً تماماً (لم يكتب فيه المستخدم شيء)، نستبدله فوراً بدلاً من حذفه
        if (count($this->items) === 1 && empty($this->items[0]['title']) && empty($this->items[0]['content'])) {
            $this->items[0] = [
                'title'   => $template['title'],
                'content' => $template['content']
            ];
        } else {
            // غير ذلك يتم إضافته كعنصر جديد لضمان عدم اختفاء البند القانوني المكتوب يدوياً
            $this->items[] = [
                'title'   => $template['title'],
                'content' => $template['content']
            ];
        }
    }

    public function generateDurationClause()
    {
        if (empty($this->contract_duration_value)) {
            return;
        }
    
        $title = "مدة العقد وسريانه";
    
        if ($this->isDurationClauseAdded()) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'بند مدة العقد مضاف بالفعل!']);
            return;
        }
    
        $unit = '';
        if ($this->contract_duration_type === 'years') {
            $unit = $this->contract_duration_value == 1 ? 'سنة واحدة' : ($this->contract_duration_value == 2 ? 'سنتين' : $this->contract_duration_value . ' سنوات');
        } elseif ($this->contract_duration_type === 'months') {
            $unit = $this->contract_duration_value . ' أشهر';
        } else {
            $unit = $this->contract_duration_value . ' يوم';
        }
    
        $content = "يسري هذا العقد ويبدأ العمل به من تاريخ توقيعه من قبل الطرفين، وتكون مدته الإجمالية هي ({$unit})، وتتجدد تلقائياً لمدة مماثلة ما لم يخطر أحد الطرفين الآخر برغبته في عدم التجديد قبل انتهاء المدة بثلاثين يوماً.";
    
        // استبدال العنصر الأول إذا كان فارغاً تماماً عند الضغط على زر التوليد الذكي للمدة
        if (count($this->items) === 1 && empty($this->items[0]['title']) && empty($this->items[0]['content'])) {
            $this->items[0] = [
                'title' => $title,
                'content' => $content
            ];
        } else {
            $this->items[] = [
                'title' => $title,
                'content' => $content
            ];
        }
    
        $this->contract_duration_value = '';
    }

    public function isDurationClauseAdded()
    {
        foreach ($this->items as $item) {
            if (isset($item['title']) && $item['title'] === "مدة العقد وسريانه"){
                return true;
            }
        }
        return false;
    }

    public function removeItem($index)
    {
        if (count($this->items) > 1) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
        } else {
            // إذا كان هو البند الوحيد المتبقي، نقوم بتصفيره بدلاً من حذفه تماماً حتى لا تنهار الواجهة
            $this->items = [['title' => '', 'content' => '']];
        }
    }

    public function moveUp($index)
    {
        if ($index > 0) {
            $temp = $this->items[$index];
            $this->items[$index] = $this->items[$index - 1];
            $this->items[$index - 1] = $temp;
            $this->items = array_values($this->items); // إعادة ضبط الـ Keys
        }
    }

    public function moveDown($index)
    {
        if ($index < count($this->items) - 1) {
            $temp = $this->items[$index];
            $this->items[$index] = $this->items[$index + 1];
            $this->items[$index + 1] = $temp;
            $this->items = array_values($this->items); // إعادة ضبط الـ Keys
        }
    }

    public function updatedSelectedCity($value)
    {
        if ($value === 'other') {
            $this->isManualCity = true;
            $this->city = '';
        } else {
            $this->isManualCity = false;
            $this->city = $value;
        }
    }
    
    public function updatedSelectedSubject($value)
    {
        if ($value === 'other') {
            $this->isManualSubject = true;
            $this->subject = ''; 
        } else {
            $this->isManualSubject = false;
            $this->subject = $value; 
        }
    }
    
    public function save($sig1 = null, $sig2 = null, $partyOneFiles = [], $partyTwoFiles = [])
    {
        $this->signature1 = $sig1;
        $this->signature2 = $sig2;

        $this->validate([
            'p1_logo' => 'nullable|image|max:2048', 
            'p2_logo' => 'nullable|image|max:2048', 
            'p1_signature_image' => 'nullable|image|max:2048',
            'p2_signature_image' => 'nullable|image|max:2048',
            'subject' => 'required|min:5',
            'city' => 'required',
            'contract_date' => 'required|date',
            'start_date' => 'required|date',
            'party_one_name' => 'required',
            'party_two_name' => 'required',
            'items.*.title' => 'required',
            'items.*.content' => 'required',
        ]);
    
        if (empty($this->items)) {
            $this->items = [['title' => '', 'content' => '']];
        }
        
        $publicHtmlStorage = '/home/u466510446/domains/arin-fuel.com/public_html/storage/';

        // معالجة الشعار للطرف الأول
        $logoPath = null;
        if ($this->p1_logo && is_object($this->p1_logo)) {
            $fileName = time() . '_' . $this->p1_logo->getClientOriginalName();
            $logoPath = $this->p1_logo->storeAs('logs', $fileName, 'public');
        
            $sourcePath = storage_path('app/public/logs/' . $fileName);
            $destinationPath = $publicHtmlStorage . 'logs/' . $fileName;
        
            if (!file_exists($publicHtmlStorage . 'logs')) {
                mkdir($publicHtmlStorage . 'logs', 0755, true);
            }
            if (file_exists($sourcePath)) {
                copy($sourcePath, $destinationPath);
            }
        }
        
        // معالجة الشعار للطرف الثاني
        $logoPath2 = null;
        if ($this->p2_logo && is_object($this->p2_logo)) {
            $fileName2 = time() . '_p2_' . $this->p2_logo->getClientOriginalName();
            $logoPath2 = $this->p2_logo->storeAs('logs', $fileName2, 'public');
        
            $sourcePath2 = storage_path('app/public/logs/' . $fileName2);
            $destinationPath2 = $publicHtmlStorage . 'logs/' . $fileName2;
        
            if (!file_exists($publicHtmlStorage . 'logs')) {
                mkdir($publicHtmlStorage . 'logs', 0755, true);
            }
            if (file_exists($sourcePath2)) {
                copy($sourcePath2, $destinationPath2);
            }
        }

        // تحديد توقيع الطرف الأول
        $p1_signature_final = null;
        if ($this->p1_signature_image && is_object($this->p1_signature_image)) {
            $signatureFileName = time() . '_sig1_' . $this->p1_signature_image->getClientOriginalName();
            $p1_signature_final = $this->p1_signature_image->storeAs('logs', $signatureFileName, 'public');
            
            $sourcePathSig1 = storage_path('app/public/logs/' . $signatureFileName);
            $destinationPathSig1 = $publicHtmlStorage . 'logs/' . $signatureFileName;
            
            if (file_exists($sourcePathSig1)) {
                copy($sourcePathSig1, $destinationPathSig1);
            }
        } elseif (!empty($this->signature1)) {
            $p1_signature_final = $this->signature1;
        }
        
        // تحديد توقيع الطرف الثاني
        $p2_signature_final = null;
        if ($this->p2_signature_image && is_object($this->p2_signature_image)) {
            $signatureFileName2 = time() . '_sig2_' . $this->p2_signature_image->getClientOriginalName();
            $p2_signature_final = $this->p2_signature_image->storeAs('logs', $signatureFileName2, 'public');
            
            $sourcePathSig2 = storage_path('app/public/logs/' . $signatureFileName2);
            $destinationPathSig2 = $publicHtmlStorage . 'logs/' . $signatureFileName2;
            
            if (file_exists($sourcePathSig2)) {
                copy($sourcePathSig2, $destinationPathSig2);
            }
        } elseif (!empty($this->signature2)) {
            $p2_signature_final = $this->signature2;
        }

        // حفظ مستندات الطرف الأول
        $p1DocsSavedPaths = [];
        if (!empty($partyOneFiles)) {
            if (!file_exists($publicHtmlStorage . 'documents')) {
                mkdir($publicHtmlStorage . 'documents', 0755, true);
            }

            foreach ($partyOneFiles as $fileData) {
                $fileBase64 = explode(',', $fileData['base64'])[1];
                $fileDecoded = base64_decode($fileBase64);
                $cleanName = time() . '_p1_' . Str::slug(pathinfo($fileData['name'], PATHINFO_FILENAME)) . '.' . pathinfo($fileData['name'], PATHINFO_EXTENSION);
                
                Storage::disk('public')->put('documents/' . $cleanName, $fileDecoded);
                file_put_contents($publicHtmlStorage . 'documents/' . $cleanName, $fileDecoded);
                
                $p1DocsSavedPaths[] = 'documents/' . $cleanName;
            }
        }

        // حفظ مستندات الطرف الثاني
        $p2DocsSavedPaths = [];
        if (!empty($partyTwoFiles)) {
            if (!file_exists($publicHtmlStorage . 'documents')) {
                mkdir($publicHtmlStorage . 'documents', 0755, true);
            }

            foreach ($partyTwoFiles as $fileData) {
                $fileBase64 = explode(',', $fileData['base64'])[1];
                $fileDecoded = base64_decode($fileBase64);
                $cleanName = time() . '_p2_' . Str::slug(pathinfo($fileData['name'], PATHINFO_FILENAME)) . '.' . pathinfo($fileData['name'], PATHINFO_EXTENSION);
                
                Storage::disk('public')->put('documents/' . $cleanName, $fileDecoded);
                file_put_contents($publicHtmlStorage . 'documents/' . $cleanName, $fileDecoded);
                
                $p2DocsSavedPaths[] = 'documents/' . $cleanName;
            }
        }
    
        // الحفظ داخل قاعدة البيانات
        $contract = DB::transaction(function () use ($p1_signature_final, $p2_signature_final, $logoPath, $logoPath2, $p1DocsSavedPaths, $p2DocsSavedPaths) {
            $newContract = Contract::create([
                'contract_number' => 'CON-' . strtoupper(Str::random(8)),
                'p1_logo_path' => $logoPath, 
                'p2_logo_path' => $logoPath2, 
                'subject' => $this->subject,
                'city' => $this->city,
                'contract_date' => $this->contract_date,
                'start_date' => $this->start_date, 
    
                // بيانات الطرف الأول والمستندات
                'party_one_name' => $this->party_one_name,
                'p1_unified_id' => $this->p1_unified_id,
                'p1_cr_date' => $this->p1_cr_date,
                'p1_address' => $this->p1_address,
                'p1_email' => $this->p1_email,
                'p1_phone' => $this->p1_phone,
                'p1_representative' => $this->p1_representative,
                'party_one_signature' => $p1_signature_final,
                'p1_documents' => !empty($p1DocsSavedPaths) ? json_encode($p1DocsSavedPaths) : null,
    
                // بيانات الطرف الثاني والمستندات
                'party_two_name' => $this->party_two_name,
                'p2_unified_id' => $this->p2_unified_id,
                'p2_cr_date' => $this->p2_cr_date,
                'p2_address' => $this->p2_address,
                'p2_email' => $this->p2_email,
                'p2_phone' => $this->p2_phone,
                'p2_representative' => $this->p2_representative,
                'party_two_signature' => $p2_signature_final,
                'p2_documents' => !empty($p2DocsSavedPaths) ? json_encode($p2DocsSavedPaths) : null,
            ]);
            
            $arabicNumbersBackend = [
                1 => 'الأول', 2 => 'الثاني', 3 => 'الثالث', 4 => 'الرابع', 5 => 'الخامس',
                6 => 'السادس', 7 => 'السابع', 8 => 'الثامن', 9 => 'التاسع', 10 => 'العاشر',
                11 => 'الحادي عشر', 12 => 'الثاني عشر', 13 => 'الثالث عشر', 14 => 'الرابع عشر', 15 => 'الخامس عشر'
            ];
            
            foreach ($this->items as $index => $item) {
                $termText = $arabicNumbersBackend[$index + 1] ?? ($index + 1);
                
                if (str_contains($item['title'], 'البند:')) {
                    $finalTitle = $item['title']; 
                } else {
                    $finalTitle = "البند {$termText} : " . trim($item['title']);
                }
            
                $newContract->items()->create([
                    'item_title' => $finalTitle, 
                    'item_content' => $item['content'],
                    'sort_order' => $index
                ]);
            }
    
            return $newContract;
        }); 
    
        return redirect()->to('/contracts/' . $contract->id);
    }

    public function render()
    {
        return view('livewire.contract-builder')->layout('layouts.app');
    }
}