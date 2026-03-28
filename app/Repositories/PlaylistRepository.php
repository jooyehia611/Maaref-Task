<?php

namespace App\Repositories;

use App\Models\Playlist;
use Illuminate\Support\Facades\DB;

class PlaylistRepository extends BaseRepository
{
    public function model(): string
    {
        return Playlist::class;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function upsertByYoutubeId(string $youtubePlaylistId, array $values): Playlist
    {
        return $this->updateOrCreate(
            ['youtube_playlist_id' => $youtubePlaylistId],
            $values
        );
    }

    /**
     * @return array{total: int, by_category: array<string, int>}
     */
    public function categoryCounts(): array
    {
        $total = Playlist::query()->count();

        $byCategory = Playlist::query()
            ->select('category', DB::raw('count(*) as c'))
            ->groupBy('category')
            ->pluck('c', 'category')
            ->all();

        return [
            'total' => $total,
            'by_category' => array_map('intval', $byCategory),
        ];
    }
}
