<?php

namespace App\Http\Controllers;

use App\Http\Requests\FetchPlaylistsRequest;
use App\Jobs\FetchPlaylistsJob;
use App\Services\PlaylistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaylistController extends Controller
{
    public function index(Request $request, PlaylistService $playlistService): View
    {
        $query = $request->query();
        $cat = $query['category'] ?? null;
        if ($cat === null || $cat === '' || strtolower((string) $cat) === 'all') {
            unset($query['category']);
        }

        $query['page'] = $query['page'] ?? 1;
        $query['per_page'] = $query['per_page'] ?? 12;

        $listRequest = Request::create($request->url(), 'GET', $query);

        $playlists = $playlistService->list($listRequest);
        $counts = $playlistService->categoryCounts();

        return view('playlists.index', [
            'playlists' => $playlists,
            'counts' => $counts,
            'activeCategory' => $request->query('category'),
        ]);
    }

    public function fetch(FetchPlaylistsRequest $request): RedirectResponse
    {
        $categories = $request->categoryLines();

        FetchPlaylistsJob::dispatch($categories);

        $queue = config('queue.default');
        $response = redirect()->route('playlists.index');

        if ($queue === 'sync') {
            return $response
                ->with('status', __('scraper.flash.sync_done'))
                ->with('status_level', 'success');
        }

        return $response;
    }
}
