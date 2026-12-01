<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalInformation extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function getImageAttribute($img)
    {
        if (!$img) {
            return asset('clients/imgs/يونس.jpg');
        }
        return asset('/images/' . $img);
    }
}
