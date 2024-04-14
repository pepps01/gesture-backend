<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CueChowMeal extends Model
{
    use HasFactory, Uuids;

    protected $guarded = ['id'];

    public function vendor()
    {
        return $this->belongsTo(CueChowVendor::class);
    }
}
