<?php

namespace App\Models;

use Database\Factories\ImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['property_id', 'image'])]
class Image extends Model
{
    /** @use HasFactory<ImageFactory> */
    use HasFactory;
}
