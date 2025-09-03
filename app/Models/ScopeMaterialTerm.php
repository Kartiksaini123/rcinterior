<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScopeMaterialTerm extends Model
{
    use HasFactory;

    protected $table = 'scope_materials_terms';

    protected $fillable = [
        'title',
        'heading1', 'subheading1',
        'heading2', 'subheading2',
        'heading3', 'subheading3',
        'heading4', 'subheading4',
    ];
}