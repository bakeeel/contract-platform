<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    // السماح بتخزين هذه الحقول
    protected $fillable = [
    'contract_number', 'subject', 'p1_logo_path','p2_logo_path','city', 'contract_date', 'start_date',
    'party_one_name', 'p1_unified_id', 'p1_cr_date', 'p1_address', 'p1_email', 'p1_phone', 'p1_representative','p1_documents',
    'party_two_name','p2_unified_id', 'p2_cr_date', 'p2_address', 'p2_email', 'p2_phone', 'p2_representative','p2_documents',
    'party_one_signature', 'party_two_signature'
    ];

    // علاقة العقد بالبنود
    public function items(): HasMany
    {
        return $this->hasMany(ContractItem::class)->orderBy('sort_order');
    }
    // علاقة جلب جميع مستندات العقد
    public function documents()
    {
        return $this->hasMany(ContractDocument::class);
    }
}