<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatsAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('stats.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $expectedPassword = (string) env('STATS_PASSWORD', 'amopoint');

        if (! hash_equals($expectedPassword, $credentials['password'])) {
            return back()
                ->withErrors(['password' => 'Неверный пароль'])
                ->onlyInput();
        }

        $request->session()->regenerate();
        $request->session()->put('stats_authenticated', true);

        return redirect()->route('stats.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('stats_authenticated');
        $request->session()->regenerateToken();

        return redirect()->route('stats.login');
    }
}
