<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class LoginTest extends DuskTestCase
{
    public function test_user_can_login()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'juan@cocinitatany.com')
                    ->type('password', 'empleado123')
                    ->press('Entrar')
                    ->assertPathIs('/dashboard');
        });
    }
}