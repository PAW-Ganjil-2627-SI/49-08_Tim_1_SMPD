<?php

namespace Tests;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\URL;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        URL::defaults([]);
    }

    public function actingAs(Authenticatable $user, $guard = null)
    {
        $role = $user->role ?? null;

        if (is_string($role) && in_array($role, ['admin', 'petugas'], true)) {
            URL::defaults(['role' => $role]);
        }

        return parent::actingAs($user, $guard);
    }
}
