<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RuleConfig extends Model
{
    protected $table = 'rules_config';

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
    ];
}
