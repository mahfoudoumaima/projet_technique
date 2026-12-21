<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_somme()
    {
        $this->get('/somme')
            ->assertOk()
            ->assertSee('30');
    }
}