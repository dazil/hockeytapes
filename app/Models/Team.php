<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'aliases',
    ];

    protected $casts = [
        'aliases' => 'array',
    ];

    public function awayGames(): HasMany
    {
        return $this->hasMany(NhlGame::class, 'away_team', 'name');
    }

    public function homeGames(): HasMany
    {
        return $this->hasMany(NhlGame::class, 'home_team', 'name');
    }

    public function games(): HasMany
    {
        return NhlGame::where('away_team', $this->name)
            ->orWhere('home_team', $this->name);
    }
}

