<?php

namespace App\Services\Jokes;

use App\Contracts\JokeProvider;
use App\DTO\JokeData;
use App\Exceptions\JokeFetchException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Throwable;

class OfficialJokeApiProvider implements JokeProvider
{
    public function __construct(
        private readonly HttpFactory $http,
        private readonly string $endpoint,
    ) {
    }

    public function fetchRandom(): JokeData
    {
        try {
            $response = $this->http
                ->timeout(10)
                ->retry(2, 500)
                ->get($this->endpoint);
        } catch (Throwable $e) {
            throw new JokeFetchException($e->getMessage(), previous: $e);
        }

        if (!$response->ok()) {
            throw new JokeFetchException('HTTP '.$response->status());
        }

        $data = $response->json();

        if (!is_array($data) || !isset($data['id'], $data['setup'], $data['punchline'])) {
            throw new JokeFetchException('Unexpected payload shape');
        }

        return new JokeData(
            externalId: (int) $data['id'],
            type:       $data['type'] ?? null,
            setup:      (string) $data['setup'],
            punchline:  (string) $data['punchline'],
        );
    }
}
