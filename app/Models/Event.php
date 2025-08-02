<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Laravel\Scout\Searchable;

class Event extends Model
{
    use HasFactory, Searchable;

    protected $fillable = [
        'name',
        'description',
        'start_time',
        'price',
        'location',
        'organizer',
        'user_id',
    ];

    /**
     * Get the user (organizer) who owns the event.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function toSearchableArray(): array
    {
        return [
            
            'name' => $this->name,
            'description' => $this->description,
            'start_time' => $this->start_time,
            'price' => $this->price,
            'location' => $this->location,
            'organizer' => $this->organizer,
        ];

    }
}
