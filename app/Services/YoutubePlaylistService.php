<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class YoutubePlaylistService
{
    /**
     * @return list<array<string, mixed>>
     */
    public function fetchTopPlaylistsForQuery(string $searchQuery, int $maxResults = 2): array
    {
        $key = config('services.youtube.key');
        if (! is_string($key) || $key === '') {
            throw new RuntimeException('YOUTUBE_DATA_API_KEY is not set.');
        }

        $search = Http::timeout(60)
            ->retry(2, 500)
            ->get('https://www.googleapis.com/youtube/v3/search', [
                'key' => $key,
                'q' => $searchQuery,
                'type' => 'playlist',
                'part' => 'snippet',
                'maxResults' => $maxResults,
            ]);

        if (! $search->successful()) {
            throw new RuntimeException('YouTube search failed: '.$search->body());
        }

        $items = $search->json('items', []);
        $ids = [];
        foreach ($items as $item) {
            $pid = data_get($item, 'id.playlistId');
            if (is_string($pid) && $pid !== '') {
                $ids[] = $pid;
            }
        }

        if ($ids === []) {
            return [];
        }

        $details = Http::timeout(60)
            ->retry(2, 500)
            ->get('https://www.googleapis.com/youtube/v3/playlists', [
                'key' => $key,
                'id' => implode(',', $ids),
                'part' => 'snippet,contentDetails',
                'maxResults' => 50,
            ]);

        if (! $details->successful()) {
            throw new RuntimeException('YouTube playlists.list failed: '.$details->body());
        }

        $out = [];
        foreach ($details->json('items', []) as $pl) {
            $id = data_get($pl, 'id');
            if (! is_string($id) || $id === '') {
                continue;
            }

            $thumb = data_get($pl, 'snippet.thumbnails.high.url')
                ?? data_get($pl, 'snippet.thumbnails.medium.url')
                ?? data_get($pl, 'snippet.thumbnails.default.url');

            $out[] = [
                'youtube_playlist_id' => $id,
                'title' => (string) data_get($pl, 'snippet.title', ''),
                'description' => data_get($pl, 'snippet.description'),
                'thumbnail_url' => is_string($thumb) ? $thumb : null,
                'channel_name' => data_get($pl, 'snippet.channelTitle'),
                'item_count' => (int) data_get($pl, 'contentDetails.itemCount', 0),
                'view_count' => null,
            ];
        }

        return $out;
    }
}
