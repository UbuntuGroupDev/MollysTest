<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'classe_id',
        'name',
        'code',
        'description',
    ];

    //this means one course belongs to one class
    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }
}
