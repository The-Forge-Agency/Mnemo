<?php

it('renders the landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Ton IA arrête')
        ->assertSee('oublier')
        ->assertSee('mcpServers')
        ->assertSee('Open source, 100% gratuit.');
});
