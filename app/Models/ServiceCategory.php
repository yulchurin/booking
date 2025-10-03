<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $id
 * @property string $name
 * @property string $code
 * @property int $sort
 */
class ServiceCategory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'sort',
        'code',
    ];
}
