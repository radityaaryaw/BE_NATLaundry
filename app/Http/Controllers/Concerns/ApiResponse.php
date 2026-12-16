<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

/**
 * Satu-satunya tempat bentuk respon sukses ditentukan:
 * { "success": true, "message": "...", "data": ..., "meta"?: {...} }
 */
trait ApiResponse
{
    protected function success(mixed $data = null, string $message = 'Berhasil.', int $status = 200, array $extra = []): JsonResponse
    {
        return response()->json(
            ['success' => true, 'message' => $message, 'data' => $data] + $extra,
            $status
        );
    }

    protected function created(mixed $data, string $message): JsonResponse
    {
        return $this->success($data, $message, 201);
    }

    protected function paginated(LengthAwarePaginator $paginator, string $message, array $extra = []): JsonResponse
    {
        return $this->success($paginator->items(), $message, 200, [
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ] + $extra);
    }
}
