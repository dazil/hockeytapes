<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Services\PathNormalizer;

class Recording extends Model
{
    protected $fillable = [
        'filename',
        'file_path',
        'parsed_date',
        'parsed_away_team',
        'parsed_home_team',
        'nhl_game_id',
        'match_confidence',
        'match_method',
        'notes',
    ];

    protected $casts = [
        'parsed_date' => 'date',
        'match_confidence' => 'decimal:2',
    ];

    /**
     * Mutator: Normalize path when setting file_path
     */
    public function setFilePathAttribute($value)
    {
        $this->attributes['file_path'] = PathNormalizer::normalizeForStorage($value);
    }

    /**
     * Accessor: Return full path when getting file_path
     */
    public function getFilePathAttribute($value)
    {
        if (empty($value)) {
            return $value;
        }
        return PathNormalizer::getFullPath($value);
    }

    /**
     * Get the raw stored path (without prefix)
     */
    public function getRawFilePathAttribute(): string
    {
        return $this->attributes['file_path'] ?? '';
    }

    public function nhlGame(): BelongsTo
    {
        return $this->belongsTo(NhlGame::class);
    }

    public function getVlcLinkAttribute(): string
    {
        return 'vlc://' . $this->file_path;
    }

    public function isMatched(): bool
    {
        return !is_null($this->nhl_game_id);
    }
}

