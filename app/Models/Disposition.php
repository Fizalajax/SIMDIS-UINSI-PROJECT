<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Disposition extends Model
{
    use HasFactory;
    use HasUuid;

    protected $fillable = [
        'uuid',
        'agenda_number',
        'incoming_letter_id',
        'official_id',
        'instruction',
        'note',
        'priority',
        'status',
        'created_by',
    ];

    public function incomingLetter(): BelongsTo
    {
        return $this->belongsTo(
            IncomingLetter::class,
            'incoming_letter_id'
        );
    }

    
    public function official(): BelongsTo
    {
        return $this->belongsTo(
            Official::class,
            'official_id'
        );
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(
            DispositionRecipient::class,
            'disposition_id'
        );
    }
}