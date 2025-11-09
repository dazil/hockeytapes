<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NhlGame extends Model
{
    protected $fillable = [
        'date',
        'time',
        'away_team',
        'away_goals',
        'home_team',
        'home_goals',
        'result',
        'attendance',
        'length',
        'type',
        'season',
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime',
        'away_goals' => 'integer',
        'home_goals' => 'integer',
        'attendance' => 'integer',
        'length' => 'integer',
    ];

    public function recordings(): HasMany
    {
        return $this->hasMany(Recording::class);
    }

    public function getSeasonAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        // Calculate season from date (NHL season typically runs Oct - June)
        if (!$this->date) {
            return null;
        }
        
        $date = is_string($this->date) ? \Carbon\Carbon::parse($this->date) : $this->date;
        $year = (int) $date->format('Y');
        $month = (int) $date->format('m');
        
        // If month is before October, it's part of previous season
        if ($month < 10) {
            return ($year - 1) . '-' . substr($year, 2);
        }
        
        return $year . '-' . substr($year + 1, 2);
    }

    public function setSeasonAttribute($value)
    {
        $this->attributes['season'] = $value;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->away_team . ' @ ' . $this->home_team . ' - ' . $this->date->format('M d, Y');
    }
}

