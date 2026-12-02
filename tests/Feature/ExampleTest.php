<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Sin sesión, el panel manda al login.
     */
    public function test_guests_are_redirected_to_the_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }
}
