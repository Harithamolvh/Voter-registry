<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'activity_type', 'ip_address', 
        'user_agent', 'additional_data', 'created_at'
    ];

    protected $casts = [
        'additional_data' => 'array',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function logActivity($userId, $activityType, $additionalData = [])
    {
        static::create([
            'user_id' => $userId,
            'activity_type' => $activityType,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'additional_data' => $additionalData,
            'created_at' => now(),
        ]);
    }
}
