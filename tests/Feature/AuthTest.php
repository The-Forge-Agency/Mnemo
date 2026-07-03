<?php

use App\Models\Project;
use App\Models\User;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

function fakeGitHubUser(int $id = 12345): SocialiteUser
{
    $githubUser = Mockery::mock(SocialiteUser::class);
    $githubUser->allows([
        'getId' => $id,
        'getName' => 'Noé Dupont',
        'getNickname' => 'noe',
        'getEmail' => 'noe@example.com',
        'getAvatar' => 'https://avatars.githubusercontent.com/u/'.$id,
    ]);

    return $githubUser;
}

it('redirects to GitHub for authentication', function () {
    config(['services.github.client_id' => 'test-id', 'services.github.client_secret' => 'test-secret']);

    $this->get(route('auth.github'))
        ->assertRedirectContains('github.com/login/oauth/authorize');
});

it('creates a user on first GitHub callback and sends them to onboarding', function () {
    Socialite::shouldReceive('driver->user')->andReturn(fakeGitHubUser());

    $this->get(route('auth.github.callback'))
        ->assertRedirect(route('onboarding'));

    $user = User::query()->where('github_id', 12345)->sole();

    expect($user->github_username)->toBe('noe')
        ->and(auth()->id())->toBe($user->id);
});

it('sends returning users with projects to the dashboard', function () {
    $user = User::factory()->create(['github_id' => 12345, 'github_username' => 'noe']);
    Project::factory()->for($user)->create();

    Socialite::shouldReceive('driver->user')->andReturn(fakeGitHubUser());

    $this->get(route('auth.github.callback'))
        ->assertRedirect(route('dashboard'));

    expect(User::query()->count())->toBe(1);
});

it('recovers gracefully from an invalid OAuth state', function () {
    Socialite::shouldReceive('driver->user')
        ->andThrow(new InvalidStateException);

    $this->get(route('auth.github.callback'))
        ->assertRedirect(route('landing'));

    expect(auth()->check())->toBeFalse()
        ->and(User::query()->count())->toBe(0);
});

it('logs out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('landing'));

    expect(auth()->check())->toBeFalse();
});

it('redirects guests hitting the app to the landing page', function () {
    $this->get('/app')->assertRedirect(route('landing'));
});
