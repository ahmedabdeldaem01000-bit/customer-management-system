<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * The single place a signed in visitor lands on after logging in: every role
 * goes to the panel it can actually use instead of a missing /dashboard page.
 */
class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request)
    {
        $rule = optional($request->user()->rule)->name;

        return match ($rule) {
            'admin', 'manager' => redirect()->route('Admin.dashboard'),
            'author' => redirect()->route('Author.dashboard.index'),
            default => redirect()->route('home'),
        };
    }
}
