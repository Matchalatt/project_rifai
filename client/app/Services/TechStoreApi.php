<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class TechStoreApi
{
    private string $baseUrl;

    private string $serverUrl;

    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('api.base_url', 'http://127.0.0.1:8000/api/v1'), '/');
        $this->serverUrl = rtrim((string) config('api.server_url', 'http://127.0.0.1:8000'), '/');
        $this->timeout = (int) config('api.timeout', 15);
    }

    public function baseUrl(): string
    {
        return $this->baseUrl;
    }

    public function serverUrl(): string
    {
        return $this->serverUrl;
    }

    private function client(?string $token = null): PendingRequest
    {
        $bearer = $token ?? session('api_token');

        $request = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->timeout($this->timeout);

        if (is_string($bearer) && $bearer !== '') {
            $request = $request->withToken($bearer);
        }

        return $request;
    }

    /**
     * @return array{ok: bool, status: int, message: string, data: mixed, meta: array<string, mixed>, errors: array<string, mixed>}
     */
    private function formatResponse(Response $response): array
    {
        $json = $response->json();

        if (!is_array($json)) {
            return [
                'ok' => $response->successful(),
                'status' => $response->status(),
                'message' => $response->successful() ? 'OK' : 'Terjadi kesalahan komunikasi dengan API Server (HTTP ' . $response->status() . ').',
                'data' => null,
                'meta' => [],
                'errors' => [],
            ];
        }

        $isOk = $response->successful() && (($json['status'] ?? true) === true);
        $errors = [];

        if ($response->status() === 422 && is_array($json['data'] ?? null)) {
            $errors = $json['data'];
        } elseif ($response->status() === 422 && is_array($json['errors'] ?? null)) {
            $errors = $json['errors'];
        }

        return [
            'ok' => $isOk,
            'status' => $response->status(),
            'message' => (string) ($json['message'] ?? ($isOk ? 'Berhasil' : 'Permintaan gagal.')),
            'data' => $json['data'] ?? null,
            'meta' => is_array($json['meta'] ?? null) ? $json['meta'] : [],
            'errors' => $errors,
        ];
    }

    /**
     * @return array{ok: bool, status: int, message: string, data: mixed, meta: array<string, mixed>, errors: array<string, mixed>}
     */
    private function connectionError(ConnectionException $e): array
    {
        return [
            'ok' => false,
            'status' => 503,
            'message' => 'Tidak dapat terhubung ke Server API (' . $this->baseUrl . '). Pastikan server Laravel backend sedang berjalan.',
            'data' => null,
            'meta' => [],
            'errors' => [],
        ];
    }

    public function get(string $uri, array $query = [], ?string $token = null): array
    {
        try {
            return $this->formatResponse($this->client($token)->get($uri, $query));
        } catch (ConnectionException $e) {
            return $this->connectionError($e);
        }
    }

    public function post(string $uri, array $data = [], ?string $token = null): array
    {
        try {
            return $this->formatResponse($this->client($token)->post($uri, $data));
        } catch (ConnectionException $e) {
            return $this->connectionError($e);
        }
    }

    public function postMultipart(
        string $uri,
        array $data,
        ?UploadedFile $file = null,
        string $fileField = 'picture',
        ?string $token = null
    ): array {
        try {
            $request = $this->client($token);

            if ($file !== null && $file->isValid()) {
                $request = $request->attach(
                    $fileField,
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                );
            }

            $multipartData = [];
            foreach ($data as $key => $value) {
                if ($value !== null) {
                    $multipartData[$key] = (string) $value;
                }
            }

            return $this->formatResponse($request->post($uri, $multipartData));
        } catch (ConnectionException $e) {
            return $this->connectionError($e);
        }
    }

    public function put(string $uri, array $data = [], ?string $token = null): array
    {
        try {
            return $this->formatResponse($this->client($token)->put($uri, $data));
        } catch (ConnectionException $e) {
            return $this->connectionError($e);
        }
    }

    public function patch(string $uri, array $data = [], ?string $token = null): array
    {
        try {
            return $this->formatResponse($this->client($token)->patch($uri, $data));
        } catch (ConnectionException $e) {
            return $this->connectionError($e);
        }
    }

    public function delete(string $uri, ?string $token = null): array
    {
        try {
            return $this->formatResponse($this->client($token)->delete($uri));
        } catch (ConnectionException $e) {
            return $this->connectionError($e);
        }
    }

    public function mapProduct(array $raw): object
    {
        $price = (int) ($raw['price'] ?? 0);
        $picturePath = $raw['picture_path'] ?? null;
        $imageUrl = asset('images/products/placeholder.svg');

        if (is_string($picturePath) && $picturePath !== '') {
            if (str_starts_with($picturePath, 'http://') || str_starts_with($picturePath, 'https://')) {
                $imageUrl = $picturePath;
            } else {
                $relative = ltrim($picturePath, '/');
                if (!str_starts_with($relative, 'images/')) {
                    $relative = 'images/products/' . $relative;
                }
                $imageUrl = url('/media/' . $relative);
            }
        }

        $specs = $raw['specifications_list'] ?? null;
        if (!is_array($specs)) {
            $rawSpecs = (string) ($raw['specifications'] ?? '');
            $specs = $rawSpecs === ''
                ? []
                : array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawSpecs))));
        }

        return (object) [
            'id' => (int) ($raw['id'] ?? 0),
            'product_name' => (string) ($raw['product_name'] ?? ''),
            'description' => $raw['description'] ?? null,
            'specifications' => $raw['specifications'] ?? null,
            'specifications_list' => $specs,
            'price' => $price,
            'formatted_price' => (string) ($raw['formatted_price'] ?? ('Rp ' . number_format($price, 0, ',', '.'))),
            'stock' => (int) ($raw['stock'] ?? 0),
            'category' => $raw['category'] ?? null,
            'picture_path' => $picturePath,
            'image_url' => $imageUrl,
            'created_at' => $this->parseDate($raw['created_at'] ?? null),
        ];
    }

    public function mapUser(?array $raw): ?object
    {
        if (!$raw) {
            return null;
        }

        $fullAddress = (string) ($raw['full_address'] ?? '');
        if ($fullAddress === '') {
            $parts = array_filter([
                $raw['address'] ?? null,
                !empty($raw['house_number']) ? 'No. ' . preg_replace('/^No\.?\s*/i', '', trim((string) $raw['house_number'])) : null,
                $raw['city'] ?? null,
            ]);
            $fullAddress = implode(', ', $parts);
        }

        return (object) [
            'id' => (int) ($raw['id'] ?? 0),
            'name' => (string) ($raw['name'] ?? ''),
            'email' => (string) ($raw['email'] ?? ''),
            'phone_number' => $raw['phone_number'] ?? null,
            'address' => $raw['address'] ?? null,
            'house_number' => $raw['house_number'] ?? null,
            'city' => $raw['city'] ?? null,
            'roles' => strtoupper((string) ($raw['roles'] ?? 'USER')),
            'full_address' => $fullAddress,
            'orders_count' => (int) ($raw['orders_count'] ?? 0),
            'created_at' => $this->parseDate($raw['created_at'] ?? null),
        ];
    }

    public function mapOrder(array $raw): object
    {
        $id = (int) ($raw['id'] ?? 0);
        $total = (int) ($raw['total'] ?? 0);

        return (object) [
            'id' => $id,
            'order_code' => (string) ($raw['order_code'] ?? ('#ORD-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT))),
            'user_id' => (int) ($raw['user_id'] ?? 0),
            'product_id' => (int) ($raw['product_id'] ?? 0),
            'quantity' => (int) ($raw['quantity'] ?? 1),
            'total' => $total,
            'formatted_total' => (string) ($raw['formatted_total'] ?? ('Rp ' . number_format($total, 0, ',', '.'))),
            'status' => strtoupper((string) ($raw['status'] ?? 'PENDING')),
            'payment_url' => $raw['payment_url'] ?? null,
            'user' => $this->mapUser(is_array($raw['user'] ?? null) ? $raw['user'] : null),
            'product' => is_array($raw['product'] ?? null) ? $this->mapProduct($raw['product']) : null,
            'created_at' => $this->parseDate($raw['created_at'] ?? null),
            'updated_at' => $this->parseDate($raw['updated_at'] ?? null),
        ];
    }

    private function parseDate(?string $value): Carbon
    {
        $tz = (string) config('app.timezone', 'Asia/Jakarta');

        if (!$value) {
            return Carbon::now($tz);
        }

        try {
            return Carbon::parse($value)->setTimezone($tz);
        } catch (\Throwable) {
            return Carbon::now($tz);
        }
    }
}
