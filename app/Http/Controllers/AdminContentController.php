<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    public function edit()
    {
        $contents = SiteContent::pluck('value', 'key');

        return view('pages.admin.content', compact('contents'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token');

        foreach ($data as $key => $value) {
            SiteContent::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Content updated successfully.');
    }
}
