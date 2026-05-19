<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class VisitController extends Controller
{
    public function store(Request $request): Response
    {
        $data = $request->validate([
            'visitor_uid' => ['nullable', 'string', 'max:64'],
            'ip' => ['nullable', 'string', 'max:45'],
            'city' => ['nullable', 'string', 'max:255'],
            'device' => ['nullable', 'string', 'max:255'],
            'user_agent' => ['nullable', 'string', 'max:2000'],
            'page_url' => ['nullable', 'url', 'max:2000'],
            'referrer' => ['nullable', 'string', 'max:2000'],
        ]);

        $userAgent = $data['user_agent'] ?? $request->userAgent();

        Visit::create([
            'visitor_uid' => $data['visitor_uid'] ?? Str::uuid()->toString(),
            'ip' => $data['ip'] ?? $request->ip(),
            'city' => $data['city'] ?? 'Unknown',
            'device' => $data['device'] ?? $this->detectDevice($userAgent),
            'user_agent' => $userAgent,
            'page_url' => $data['page_url'] ?? null,
            'referrer' => $data['referrer'] ?? null,
            'visited_at' => now(),
        ]);

        return $this->corsResponse(['status' => 'ok'], 201);
    }

    public function options(): Response
    {
        return $this->corsResponse([], 204);
    }

    private function detectDevice(?string $userAgent): string
    {
        $userAgent = strtolower($userAgent ?? '');

        return match (true) {
            str_contains($userAgent, 'tablet'), str_contains($userAgent, 'ipad') => 'tablet',
            str_contains($userAgent, 'mobi'), str_contains($userAgent, 'android'), str_contains($userAgent, 'iphone') => 'mobile',
            default => 'desktop',
        };
    }

    private function corsResponse(array $payload, int $status): Response
    {
        return response($status === 204 ? null : json_encode($payload), $status, [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Accept',
            'Content-Type' => 'application/json',
        ]);
    }
}
