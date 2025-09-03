<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForceMajeureTerm extends Model
{
    use HasFactory;

    protected $table = 'force_majeure_terms';

    protected $fillable = [
        'title',
        'heading1', 'subheading1',
        'heading2', 'subheading2',
    ];
}
