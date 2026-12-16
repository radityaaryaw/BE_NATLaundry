<?php

use App\Exceptions\ApiException;
use App\Http\Middleware\EnsureRole;
use App\Models\DetailPesanan;
use App\Models\JenisLayanan;
use App\Models\Layanan;
use App\Models\Pengguna;
use App\Models\Pesanan;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // dipakai di routes/api.php sebagai role:admin / role:pelanggan
        $middleware->alias([
            'role' => EnsureRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        /*
         | Semua error diubah jadi JSON di SATU tempat ini, jadi controller
         | tidak perlu try/catch lagi. Bentuk respon error selalu:
         | { "success": false, "message": "...", "errors": {...}? }
         */
        $exceptions->shouldRenderJsonWhen(fn () => true);

        $gagal = fn (string $pesan, int $status, array $tambahan = [], array $header = []) =>
            response()->json(['success' => false, 'message' => $pesan] + $tambahan, $status, $header);

        // 422 - validasi (FormRequest / $request->validate)
        $exceptions->render(function (ValidationException $e) use ($gagal) {
            $errors = $e->errors();

            return $gagal(
                collect($errors)->flatten()->first() ?? 'Data yang dikirim tidak valid.',
                422,
                ['errors' => $errors]
            );
        });

        // error bisnis yang sengaja dilempar dari service/middleware
        $exceptions->render(function (ApiException $e) use ($gagal) {
            return $gagal($e->getMessage(), $e->status(), $e->errors() ? ['errors' => $e->errors()] : []);
        });

        // 401 - token tidak ada / tidak valid
        $exceptions->render(function (AuthenticationException $e) use ($gagal) {
            return $gagal('Sesi tidak valid atau sudah berakhir. Silakan login kembali.', 401);
        });

        // 404 - route tidak ada, atau data tidak ditemukan (route model binding / findOrFail)
        $exceptions->render(function (NotFoundHttpException $e) use ($gagal) {
            $previous = $e->getPrevious();

            if ($previous instanceof ModelNotFoundException) {
                $label = [
                    Pengguna::class => 'Pengguna',
                    JenisLayanan::class => 'Jenis layanan',
                    Layanan::class => 'Layanan',
                    Pesanan::class => 'Pesanan',
                    DetailPesanan::class => 'Detail pesanan',
                ][$previous->getModel()] ?? 'Data';

                return $gagal("{$label} tidak ditemukan.", 404);
            }

            return $gagal('Endpoint tidak ditemukan.', 404);
        });

        // 409 - data masih dipakai tabel lain / duplikat (pelanggaran constraint database)
        $exceptions->render(function (QueryException $e) use ($gagal) {
            if (str_starts_with((string) $e->getCode(), '23')) {
                return $gagal('Data tidak dapat diproses karena masih terkait dengan data lain atau sudah dipakai.', 409);
            }

            return null; // biarkan jatuh ke handler 500 di bawah
        });

        // 403 / 405 / 429 dst.
        $exceptions->render(function (HttpExceptionInterface $e) use ($gagal) {
            $pesan = match ($e->getStatusCode()) {
                403 => 'Anda tidak memiliki akses ke sumber daya ini.',
                405 => 'Metode HTTP tidak diizinkan untuk endpoint ini.',
                429 => 'Terlalu banyak permintaan. Coba lagi beberapa saat lagi.',
                default => $e->getMessage() ?: 'Terjadi kesalahan.',
            };

            return $gagal($pesan, $e->getStatusCode(), [], $e->getHeaders());
        });

        // 500 - sisanya. Error aslinya tetap tercatat di storage/logs/laravel.log
        $exceptions->render(function (Throwable $e, Request $request) use ($gagal) {
            return $gagal(
                'Terjadi kesalahan pada server.',
                500,
                config('app.debug') ? ['debug' => $e->getMessage()] : []
            );
        });
    })->create();
