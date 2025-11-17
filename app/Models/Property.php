<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{

    protected $fillable = [

        'title',
        'description',
        'full_address',
        'zip_code',
        'country',
        'province_state',
        'neighborhood',
        'location',
        'price',
        'user_id',
        'unit_price',
        'before_price_label',
        'after_price_label',
        'property_type',
        'property_status',
        'property_label',
        'size_sqft',
        'land_area_sqft',
        'property_id',
        'rooms',
        'bedrooms',
        'bathrooms',
        'garages',
        'garage_size_sqft',
        'year_built',

    ];
    
    public function images(): HasMany {

        return $this->hasMany(PropertyImage::class);

    }

    public function user(): BelongsTo {

        return $this->belongsTo(User::class);

    }

}
