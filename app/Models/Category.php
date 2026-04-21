<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'icon', 'color'];
    
    protected $with = ['translations'];
    
    public function translations(): HasMany
    {
        return $this->hasMany(CategoryTranslation::class);
    }
    
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }
    
    // Get translated name
    public function getNameAttribute($value)
    {
        $locale = app()->getLocale();
        $translation = $this->translations->where('locale', $locale)->first();
        
        if ($translation) {
            return $translation->name;
        }
        
        // Fallback to default name
        return $value;
    }
    
    // Get name for specific locale
    public function getNameInLocale($locale)
    {
        $translation = $this->translations->where('locale', $locale)->first();
        return $translation ? $translation->name : $this->name;
    }
}