<?php

namespace App\Contracts;

use App\DTO\JokeData;

interface JokeProvider
{
    public function fetchRandom(): JokeData;
}
