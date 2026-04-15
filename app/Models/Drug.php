<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drug extends Model
{
    protected $fillable = ['drug_category_id', 'name', 'price', 'stock_quantity', 'description'];

    public function category()
    {
        return $this->belongsTo(DrugCategory::class, 'drug_category_id');
    }
}
