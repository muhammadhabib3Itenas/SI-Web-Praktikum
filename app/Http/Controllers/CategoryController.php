<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\categories;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        categories::create([
            'name' => $request->name
        ]);

        return redirect('/admin');
    }

    public function destroy($id)
    {
        $cat = categories::findOrFail($id);
        $cat->products()->detach();
        $cat->delete();

        return redirect('/admin');
    }
}
