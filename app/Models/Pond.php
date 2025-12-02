<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pond extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'category',
        'location',
        'status',
    ];

    // A Pond can have many Nets
    public function nets()
    {
        return $this->hasMany(Net::class);
    }

    // A Pond can have many Stocking Logs
    public function stockingLogs()
    {
        return $this->hasMany(StockingLog::class);
    }

    // ✅ Add this: A Pond can have many Water Parameters
    public function waterParameters()
    {
        return $this->hasMany(WaterParameter::class, 'pond_id', 'id');
    }
}
