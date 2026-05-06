<?php

namespace App\Http\Controllers;

use App\Http\Resources\JokeResource;
use App\Models\Joke;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JokeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return JokeResource::collection(
            Joke::orderByDesc('fetched_at')->get()
        );
    }
}
