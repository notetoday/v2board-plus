<?php

namespace App\Models;

use App\Utils\TicketSanitizer;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'v2_ticket';
    protected $dateFormat = 'U';
    protected $guarded = ['id'];
    protected $casts = [
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp'
    ];

    public function getSubjectAttribute($value)
    {
        return TicketSanitizer::clean($value);
    }
}
