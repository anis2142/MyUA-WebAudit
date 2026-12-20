<?php

namespace Tests\Feature;

use Tests\TestCase;

class StarterPagesTest extends TestCase
{
    // Starter-only smoke checks. Replace with role-aware/module tests as features are implemented.
    public function test_module_preview_pages_load(): void
    {
        foreach ([
            '/dashboard', '/rankings', '/login', '/register', '/users', '/users/create',
            '/users/1', '/users/1/edit', '/profile', '/audits', '/audits/create',
            '/audits/1', '/audits/1/edit', '/comparison', '/benchmarking',
            '/universities', '/universities/create', '/universities/1', '/universities/1/edit',
        ] as $path) {
            $this->get($path)->assertOk()->assertSee('Starter page');
        }
    }

    public function test_unimplemented_pdf_routes_fail_explicitly(): void
    {
        $this->get('/reports/benchmarking/pdf')->assertStatus(501);
        $this->get('/reports/audits/1/pdf')->assertStatus(501);
    }
}
