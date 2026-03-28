<?php

namespace App\Models;

class Playlist extends BaseModel
{
    /** @var list<string> */
    protected array $filterable = ['category'];

    /** @var list<string> */
    protected array $searchable = ['title', 'channel_name'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'youtube_playlist_id',
        'title',
        'description',
        'thumbnail_url',
        'channel_name',
        'category',
        'item_count',
        'view_count',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'item_count' => 'integer',
            'view_count' => 'integer',
        ];
    }
}
