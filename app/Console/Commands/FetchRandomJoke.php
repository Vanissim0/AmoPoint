<?php

namespace App\Console\Commands;

use App\Models\ApiRecord;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

#[Signature('jokes:fetch')]
#[Description('Fetch a random joke from official-joke-api and store it in the database')]
class FetchRandomJoke extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            $response = Http::timeout(10)
                ->retry(2, 300)
                ->acceptJson()
                ->get('https://official-joke-api.appspot.com/random_joke');
        } catch (ConnectionException $exception) {
            $this->error('The joke API is unavailable: '.$exception->getMessage());

            return self::FAILURE;
        }

        if ($response->failed()) {
            $this->error('The joke API request failed with status '.$response->status().'.');

            return self::FAILURE;
        }

        $joke = $response->json();

        if (! is_array($joke) || empty($joke['setup']) || empty($joke['punchline'])) {
            $this->error('The joke API returned an unexpected payload.');

            return self::FAILURE;
        }

        $record = ApiRecord::create([
            'source' => 'official-joke-api',
            'external_id' => $joke['id'] ?? null,
            'type' => $joke['type'] ?? null,
            'setup' => $joke['setup'],
            'punchline' => $joke['punchline'],
            'payload' => $joke,
            'fetched_at' => now(),
        ]);

        $this->info("Stored joke #{$record->id}: {$record->setup}");

        return self::SUCCESS;
    }
}
