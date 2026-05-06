<?php

namespace App\Console\Commands;

use App\Actions\StoreJokeAction;
use App\Contracts\JokeProvider;
use App\Exceptions\JokeFetchException;
use Illuminate\Console\Command;

class FetchJokesCommand extends Command
{
    protected $signature = 'jokes:fetch';
    protected $description = 'Получить случайную шутку и сохранить в БД';

    public function handle(JokeProvider $provider, StoreJokeAction $store): int
    {
        try {
            $data = $provider->fetchRandom();
        } catch (JokeFetchException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $joke = $store->execute($data);
        $this->info("#{$joke->external_id}: {$joke->setup}");

        return self::SUCCESS;
    }
}
