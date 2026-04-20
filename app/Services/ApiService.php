<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiService
{
    private string $baseUrl = 'http://localhost:8000/api';

    private function normalizeResponse($data): array
    {
        if (!is_array($data)) {
            return [];
        }
        
        if (isset($data['data']) && is_array($data['data'])) {
            return $data['data'];
        }
        
        if (isset($data['data']) && is_object($data['data'])) {
            return [$data['data']];
        }
        
        if (isset($data['error'])) {
            return [];
        }
        
        return $data;
    }

    public function get(string $endpoint): array
    {
        try {
            $response = Http::get("{$this->baseUrl}{$endpoint}");
            $data = $response->json();
            return $this->normalizeResponse($data);
        } catch (\Exception $e) {
            return [];
        }
    }

    public function post(string $endpoint, array $data): array
    {
        try {
            $response = Http::post("{$this->baseUrl}{$endpoint}", $data);
            $result = $response->json();
            return $this->normalizeResponse($result);
        } catch (\Exception $e) {
            return [];
        }
    }

    public function put(string $endpoint, array $data): array
    {
        try {
            $response = Http::put("{$this->baseUrl}{$endpoint}", $data);
            $result = $response->json();
            return $this->normalizeResponse($result);
        } catch (\Exception $e) {
            return [];
        }
    }

    public function delete(string $endpoint): array
    {
        try {
            $response = Http::delete("{$this->baseUrl}{$endpoint}");
            $result = $response->json();
            return $this->normalizeResponse($result);
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getSingle(string $endpoint)
    {
        try {
            $response = Http::get("{$this->baseUrl}{$endpoint}");
            $data = $response->json();
            
            if (is_array($data)) {
                if (isset($data['data'])) {
                    return $data['data'];
                }
                if (count($data) > 0 && isset($data[0])) {
                    return $data[0];
                }
                return $data;
            }
            
            return $data;
        } catch (\Exception $e) {
            return [];
        }
    }
}
