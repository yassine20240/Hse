<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','image','description','subcategory_id','size','technicalinfo','recommendedfor','code'];

    protected $appends = [
        'name_localized',
        'description_localized',
        'recommendedfor_localized',
        'technicalinfo_localized'
    ];

    public function getNameLocalizedAttribute()
    {
        return app()->getLocale() === 'fr' && $this->name_fr
            ? $this->name_fr
            : $this->name;
    }

    public function getDescriptionLocalizedAttribute()
    {
        return app()->getLocale() === 'fr' && $this->description_fr
            ? $this->description_fr
            : $this->description;
    }

    public function getRecommendedforLocalizedAttribute()
    {
        return app()->getLocale() === 'fr' && $this->recommendedfor_fr
            ? $this->recommendedfor_fr
            : $this->recommendedfor;
    }

    public function getTechnicalinfoLocalizedAttribute()
    {
        return app()->getLocale() === 'fr' && $this->technicalinfo_fr
            ? $this->technicalinfo_fr
            : $this->technicalinfo;
    }
public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
public function orders()
{
    return $this->hasMany(Order::class);
}


}

