<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    private ?Cloudinary $cloudinary = null;
    private bool $configured = false;

    public function __construct()
    {
        $this->configure();
    }

    private function configure(): void
    {
        // Use CLOUDINARY_URL if available (includes SSL options for local dev)
        $cloudinaryUrl = env('CLOUDINARY_URL');

        if ($cloudinaryUrl) {
            $this->cloudinary = new Cloudinary($cloudinaryUrl);
            $this->configured = true;
            return;
        }

        // Fallback to individual config
        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        if (! $cloudName || ! $apiKey || ! $apiSecret) {
            $this->configured = false;
            return;
        }

        $config = [
            'cloud' => [
                'cloud_name' => $cloudName,
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
            ],
            'url' => [
                'secure' => config('services.cloudinary.secure', true),
            ],
        ];

        // Disable SSL verification in local/dev (Windows cURL fix)
        if (app()->environment('local')) {
            $config['curl'] = [
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ];
        }

        $this->cloudinary = new Cloudinary($config);

        $this->configured = true;
    }

    public function upload(UploadedFile $file, string $folder = 'plantas'): string
    {
        if (! $this->configured) {
            $msg = 'Cloudinary não configurado. Verifique CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, CLOUDINARY_API_SECRET no Render.';
            Log::error($msg);
            throw new \RuntimeException($msg);
        }

        try {
            Log::info('Cloudinary upload attempt', ['folder' => $folder, 'file' => $file->getRealPath()]);
            $result = $this->cloudinary->uploadApi()->upload(
                $file->getRealPath(),
                [
                    'folder' => $folder,
                    'public_id' => uniqid('planta_'),
                    'overwrite' => true,
                    'resource_type' => 'image',
                ]
            );

            Log::info('Cloudinary upload success', ['url' => $result['secure_url'] ?? 'none']);
            return $result['secure_url'] ?? throw new \RuntimeException('Cloudinary não retornou URL');
        } catch (\Throwable $e) {
            $msg = 'Falha no upload Cloudinary: ' . $e->getMessage();
            Log::error($msg, ['trace' => $e->getTraceAsString()]);
            throw new \RuntimeException($msg, 0, $e);
        }
    }

    public function delete(string $publicId): void
    {
        if (! $this->configured) {
            throw new \RuntimeException('Cloudinary não configurado');
        }

        try {
            $this->cloudinary->uploadApi()->destroy($publicId);
        } catch (\Throwable $e) {
            Log::error('Cloudinary delete failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            throw new \RuntimeException('Falha ao apagar imagem: ' . $e->getMessage(), 0, $e);
        }
    }

    public function isConfigured(): bool
    {
        return $this->configured;
    }
}