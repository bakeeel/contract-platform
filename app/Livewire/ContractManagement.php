<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads; // مهم جداً لرفع الصور
use Livewire\WithPagination;
use App\Models\Contract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContractManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $dateFrom = '';
    public $dateTo = '';

    // إعادة الترقيم عند البحث
    public function updatingSearch() { $this->resetPage(); }

    public function deleteContract($id)
    {
        $contract = Contract::find($id);
        if ($contract) {
            $contract->delete();
            session()->flash('message', 'تم حذف العقد بنجاح.');
        }
    }

    public function render()
    {
        $contracts = Contract::query()
            ->when($this->search, function ($query) {
                $query->where('subject', 'like', '%' . $this->search . '%');
            })
            ->when($this->dateFrom, function ($query) {
                $query->whereDate('contract_date', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                $query->whereDate('contract_date', '<=', $this->dateTo);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.contract-management', [
            'contracts' => $contracts
        ]);
    }

    // أضف هذه الدالة داخل الكلاس
    public function clearFilters()
        {
            $this->reset(['search', 'dateFrom', 'dateTo']);
            $this->resetPage(); // تعيد المستخدم إلى الصفحة الأولى بعد تصفير البيانات
        }
}