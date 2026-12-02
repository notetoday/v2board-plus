<?php

namespace App\Models;

use App\Utils\TicketSanitizer;
use Illuminate\Database\Eloquent\Model;

class TicketMessage extends Model
{
    protected $table = 'v2_ticket_message';
    protected $dateFormat = 'U';
    protected $guarded = ['id'];
    protected $casts = [
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp'
    ];

    public function getMessageAttribute($value)
    {
        return TicketSanitizer::clean($value);
    }
}
