<?php

namespace App\Actions;

use App\DTO\JokeData;
use App\Models\Joke;

class StoreJokeAction
{
    public function execute(JokeData $data): Joke
    {
        return Joke::updateOrCreate(
            ['external_id' => $data->externalId],
            [
                'type'       => $data->type,
                'setup'      => $data->setup,
                'punchline'  => $data->punchline,
                'fetched_at' => now(),
            ],
        );
    }
}
