<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    public function guest()
{
    return $this->belongsTo(Guest::class);
}

public function room()
{
    return $this->belongsTo(Room::class);
}
// app/Models/Booking.php

public function paymentMethod()
{
    return $this->belongsTo(PaymentMethod::class);
}
public function payment()
{
    return $this->hasOne(Payment::class);
}

 protected $fillable = [
        'guest_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'booking_code',
        'status',
    ];
}
