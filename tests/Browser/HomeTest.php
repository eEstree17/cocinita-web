<?php
namespace Tests\Browser;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class HomeTest extends DuskTestCase
{
    public function test_home_page()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                    ->assertSee('El Sabor del Hogar')
                    ->assertSee('Cocinita Tany')
                    ->assertSee('Ver menú completo');
        });
    }
}
