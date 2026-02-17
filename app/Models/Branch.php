<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = ['branch_code', 'branch_name'];

    public function images()
    {
        return $this->hasMany(BranchImage::class);
    }

    public function getImageCountAttribute()
    {
        return $this->images()->count();
    }

    public function canUploadMore()
    {
        return $this->images()->count() < 5;
    }

    public function getRemainingSlotsAttribute()
    {
        return 5 - $this->images()->count();
    }
}
