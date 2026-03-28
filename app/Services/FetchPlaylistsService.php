<?php

namespace App\Services;

use App\Repositories\PlaylistRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class FetchPlaylistsService
{
    public function __construct(
        protected AiCourseTitleService $aiCourseTitleService,
        protected YoutubePlaylistService $youtubePlaylistService,
        protected PlaylistRepository $playlistRepository
    ) {}

    /**
     * @param  list<string>  $categories
     */
    public function run(array $categories): void
    {
        foreach ($categories as $category) {
            try {
                $titles = $this->aiCourseTitleService->generateCourseTitles($category);
            } catch (Throwable $e) {
                Log::error('AI title generation failed', ['category' => $category, 'error' => $e->getMessage()]);
                throw $e;
            }

            foreach ($titles as $title) {
                try {
                    $playlists = $this->youtubePlaylistService->fetchTopPlaylistsForQuery($title, 2);
                } catch (Throwable $e) {
                    Log::warning('YouTube fetch failed for title', ['title' => $title, 'error' => $e->getMessage()]);

                    continue;
                }

                foreach ($playlists as $row) {
                    DB::transaction(function () use ($row, $category): void {
                        $id = (string) $row['youtube_playlist_id'];
                        $this->playlistRepository->upsertByYoutubeId($id, [
                            'title' => (string) $row['title'],
                            'description' => $row['description'],
                            'thumbnail_url' => $row['thumbnail_url'],
                            'channel_name' => $row['channel_name'],
                            'category' => $category,
                            'item_count' => $row['item_count'],
                            'view_count' => $row['view_count'],
                        ]);
                    });
                }
            }
        }
    }
}
