<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlacementpartnerContent extends Model
{
    use HasFactory;
    public $table = 'placementpartner_contents';
    public $timestamps = false;
    protected $fillable = [
        'partner_name',
        'partner_img',
    ];
}
