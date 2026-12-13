<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Support\Settings;

class LayoutsController
{
    public function index()
    {
        return view('cloudzy::admin.layouts', [
            'layout' => Settings::layout(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'sidebar_mode' => ['required', 'in:single,dual,collapsed'],
            'density' => ['required', 'in:compact,comfortable'],
            'position' => ['required', 'in:left,right'],
            'sidebar_width' => ['required', 'integer', 'min:220', 'max:360'],
            'header' => ['required', 'in:standard,minimal'],
            'footer' => ['required', 'in:standard,minimal'],
            'content_width' => ['required', 'in:fluid,boxed'],
        ]);

        $data['sticky'] = $request->boolean('sticky');
        Settings::saveLayout($data);

        return back()->with('success', 'Layout saved. The customer portal picks it up on the next page load.');
    }
}
