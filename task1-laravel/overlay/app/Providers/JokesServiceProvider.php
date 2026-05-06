<?php

namespace App\Providers;

use App\Contracts\JokeProvider;
use App\Services\Jokes\OfficialJokeApiProvider;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\ServiceProvider;

class JokesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(JokeProvider::class, function (Application $app) {
            return new OfficialJokeApiProvider(
                http:     $app->make(HttpFactory::class),
                endpoint: (string) config('jokes.url'),
            );
        });
    }
}
