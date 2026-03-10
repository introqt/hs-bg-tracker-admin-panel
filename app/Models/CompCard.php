<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CompCard extends Pivot
{
    protected $table = 'comp_cards';

    public $timestamps = false;
}
