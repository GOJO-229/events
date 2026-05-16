<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;

class SiteSettingsController extends Controller
{
    public function edit()
    {
        return view('dashboard.settings.edit');
    }

    public function update()
    {
        return redirect()->back()->with('info', 'Fonctionnalité à venir.');
    }
}
