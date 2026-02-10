<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Office extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'is_active',
        'description',
        'address',
        'phone',
        'email',
    ];
 

    public function zones()
    {
        return $this->hasMany(Zone::class);
    }

	public function activeZones()
	{
		return $this->hasMany(Zone::class)->where('is_active', true);
	}

	public function getContent()
	{
		return;
	}

	public function scopeActive($q)
	{
		return $q->whereRaw('is_active IS TRUE');
	}
}

