<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;

class Transaction extends Model
{
    use SoftDeletes;
    protected $fillable = ["amount", "category_id", "date", "user_id"];
    protected $casts = [
        "date" => 'datetime'
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function getDateAttribute($value)
    {
        return Carbon::parse($value)->setTimezone("Asia/Ho_Chi_Minh")->format('Y-m-d H:i:s');
    }
}
