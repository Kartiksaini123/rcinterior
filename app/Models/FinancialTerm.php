<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialTerm extends Model
{
    use HasFactory;

    protected $table = 'financial_terms';

    protected $fillable = [
        'title',
        'description',
        'heading1',
        'subheading1',
        'heading2',
        'subheading2',
    ];
}
