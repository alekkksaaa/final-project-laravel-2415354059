<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'customer_id',
        'service_id',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    // Relasi balik ke Customer (Halaman 3: Banyak subscription dimiliki 1 Customer)
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Relasi balik ke Service (Halaman 4: Banyak subscription memakai 1 Service)
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}