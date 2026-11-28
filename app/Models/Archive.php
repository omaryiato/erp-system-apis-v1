<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    public const ARCHIVE_ATTRIBUTES = [
        'attribute_1',
        'attribute_2',
        'attribute_3',
        'attribute_4',
        'attribute_5',
        'attribute_6',
        'attribute_7',
        'attribute_8',
        'attribute_9',
        'attribute_10',
    ];

    protected $table = 'archive_v1';

    public $timestamps = false;

    protected $fillable = self::ARCHIVE_ATTRIBUTES;
}
