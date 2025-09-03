<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotationItem extends Model
{
    protected $fillable = [
        'client_id', 'item_name', 'custom_item', 'notes', 'unit', 'quantity', 'rate', 'total'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}