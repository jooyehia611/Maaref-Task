<?php

namespace App\Jobs;

use App\Services\FetchPlaylistsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class FetchPlaylistsJob implements ShouldQueue
{
    use Queueable;

    /**
     * @param  list<string>  $categories
     */
    public function __construct(
        public array $categories
    ) {
        $this->onQueue('default');
    }

    public function handle(FetchPlaylistsService $fetchPlaylistsService): void
    {
        Log::info('FetchPlaylistsJob started', ['categories' => $this->categories]);
        $fetchPlaylistsService->run($this->categories);
        Log::info('FetchPlaylistsJob finished');
    }
}
