<?php

use App\Models\Idea;
use App\Models\Step;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

test('is belong to the user', function () {
    $idea = Idea::factory()->create();

    expect($idea->user)->toBeInstanceOf(User::class);
});

test('is have steps', function () {
    $idea = Idea::factory()->create();
    Step::factory()->count(2)->create(['idea_id' => $idea->id]);

    expect($idea->steps)
        ->toBeInstanceOf(Collection::class)
        ->toHaveCount(2);
});
