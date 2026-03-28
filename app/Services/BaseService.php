<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

abstract class BaseService
{
    public function __construct(
        protected BaseRepository $repository
    ) {}

    /**
     * @param  array<int, string>  $with
     * @return LengthAwarePaginator<int, \Illuminate\Database\Eloquent\Model>
     */
    public function list(?Request $request = null, array $with = []): LengthAwarePaginator
    {
        return $this->repository->list($request, $with);
    }
}
