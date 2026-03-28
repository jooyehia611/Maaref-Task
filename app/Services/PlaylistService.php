<?php

namespace App\Services;

use App\Repositories\PlaylistRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class PlaylistService extends BaseService
{
    public function __construct(
        protected PlaylistRepository $playlistRepository
    ) {
        parent::__construct($playlistRepository);
    }

    /**
     * @param  array<int, string>  $with
     * @return LengthAwarePaginator<int, \App\Models\Playlist>
     */
    public function list(?Request $request = null, array $with = []): LengthAwarePaginator
    {
        return $this->playlistRepository->list($request, $with);
    }

    /**
     * @return array{total: int, by_category: array<string, int>}
     */
    public function categoryCounts(): array
    {
        return $this->playlistRepository->categoryCounts();
    }
}
