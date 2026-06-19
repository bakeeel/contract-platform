<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractItem extends Model
{
    protected $fillable = ['contract_id', 'item_title', 'item_content', 'sort_order'];

    // العودة للعقد الأب
    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}