<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    //
    protected $guarded = [];
    protected function casts(): array
    {
        return [
            'name' => 'array'
        ];
    }
    function products()
    {
        return $this->hasMany(Product::class);
    }
    function getTransNameAttribute()
    {
        return $this->name[app()->getLocale()] ?? '';
    }
    function getNameEnAttribute()
    {
        return $this->name['en'] ?? '';
    }
    function getNameArAttribute()
    {
        return $this->name['ar'] ?? '';
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image ?? '', 'http')) {
            return $this->image;
        }
        return asset('storage/' . $this->image);
    }
}
