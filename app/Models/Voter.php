<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Voter extends Model
{
     use HasFactory, HasUuids, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id', 'register_id', 'first_name', 'last_name', 
        'date_of_birth', 'mobile', 'email', 'address', 
        'taluk', 'district', 'state', 'slug', 'age', 'is_attended'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_attended' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($voter) {
            if (!$voter->register_id) {
                $voter->register_id = 'VR' . date('Y') . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
            }
            if (!$voter->slug) {
                $voter->slug = Str::slug($voter->first_name . '-' . $voter->last_name . '-' . $voter->register_id);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor for date format (m/d/Y)
    public function getFormattedDateOfBirthAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->format('m/d/Y') : null;
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('m/d/Y');
    }

    // Mutator to calculate age when DOB is set
    public function setDateOfBirthAttribute($value)
    {
        $this->attributes['date_of_birth'] = $value;
        $this->attributes['age'] = now()->parse($value)->age;
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getIsAdultAttribute()
    {
        return $this->age >= 18;
    }
}
