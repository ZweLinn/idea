<?php

it('registers a user', function () {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john.doe@example.com')
        ->fill('password', 'password')
        ->fill('password_confirmation', 'password')
        ->submit()
        ->assertPathIs('/')
        ->assertNoJavaScriptErrors();

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', ['email' => 'john.doe@example.com']);
});
