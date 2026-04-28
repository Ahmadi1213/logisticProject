<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable =[

       'purchase_date',
        'number',
        'description',
        'supplier_id',

    ];
      

    public function supplier()
{
    return $this->belongsTo(Supplier::class);
}

public function showPurchase($id){
    $query  = $this->join('suppliers','suppliers.id','purchases.supplier_id')
    ->selectRaw('purchases.*, suppliers.name as supplier_name')
    ->where('purchases.id', $id)
    ->first();

    return $query;
}


public function showPurchaseItems($purchase_id)
{
    return PurchaseItem::join('items', 'items.id', 'purchase_items.item_id')
        ->selectRaw('purchase_items.*, items.name as item_name')
        ->where('purchase_items.purchase_id', $purchase_id)
        ->get();
}


        
}
