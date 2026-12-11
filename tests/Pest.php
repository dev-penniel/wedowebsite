<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

function adminUser(array $attributes = []): User
{
    return User::factory()->admin()->create($attributes);
}

function editorUser(array $attributes = []): User
{
    return User::factory()->editor()->create($attributes);
}
