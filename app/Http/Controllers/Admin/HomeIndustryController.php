<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeIndustry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeIndustryController extends Controller
{
    public function index()
    {
        $items = HomeIndustry::latest()->get();
        return view('admins.pages.home_industries.index', compact('items'));
    }

    public function create()
    {
        return view('admins.pages.home_industries.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif,webp,ico|max:5120',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/home_industries');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $data['icon'] = 'uploads/home_industries/' . $filename;
        }

        HomeIndustry::create($data);

        return redirect()->route('admin.home-industries.index')->with('success', 'Home Industry added successfully.');
    }

    public function edit(HomeIndustry $homeIndustry)
    {
        return view('admins.pages.home_industries.edit', compact('homeIndustry'));
    }

    public function update(Request $request, HomeIndustry $homeIndustry)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,ico|max:5120',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($request->hasFile('icon')) {
            if (!empty($homeIndustry->icon) && File::exists(public_path($homeIndustry->icon))) {
                File::delete(public_path($homeIndustry->icon));
            }
            $file = $request->file('icon');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/home_industries');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $data['icon'] = 'uploads/home_industries/' . $filename;
        } else {
            unset($data['icon']);
        }

        $homeIndustry->update($data);

        return redirect()->route('admin.home-industries.index')->with('success', 'Home Industry updated successfully.');
    }

    public function destroy(HomeIndustry $homeIndustry)
    {
        if (!empty($homeIndustry->icon) && File::exists(public_path($homeIndustry->icon))) {
            File::delete(public_path($homeIndustry->icon));
        }

        $homeIndustry->delete();

        return redirect()->route('admin.home-industries.index')->with('success', 'Home Industry deleted successfully.');
    }
}
