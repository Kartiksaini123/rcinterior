<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'client_name', 'phone', 'address', 'project_type', 'duration', 'quotation_id'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($client) {
            $client->quotation_id = self::generateQuotationId();
        });
    }

    public function quotationItems()
    {
        return $this->hasMany(QuotationItem::class, 'client_id');
    }

    private static function generateQuotationId()
    {
        $year = date('Y');
        $lastId = self::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
        $nextIncrement = $lastId ? ((int)substr($lastId->quotation_id, -3)) + 1 : 1;
        return 'RC/INT/' . $year . '/' . str_pad($nextIncrement, 3, '0', STR_PAD_LEFT);
    }
}