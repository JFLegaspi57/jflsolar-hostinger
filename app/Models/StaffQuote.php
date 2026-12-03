<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A quotation made by JFL Solar staff in Admin → Quotations (any kind: supply only, installed system, services). */
class StaffQuote extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'sections' => 'array', 'notes' => 'array', 'quote_date' => 'date',
            'package_price' => 'float', 'discount' => 'float', 'add_vat' => 'boolean',
        ];
    }
}
