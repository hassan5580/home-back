<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia

{
    use InteractsWithMedia;
    protected $fillable = [
        'name',
        'des',
        'price',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
    
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
