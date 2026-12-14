<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeStat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeStatController extends Controller
{
    public function index()
    {
        $items = HomeStat::latest()->get();
        return view('admins.pages.home_stats.index', compact('items'));
    }

    public function create()
    {
        return view('admins.pages.home_stats.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'number' => 'required|string|max:50',
            'suffix' => 'nullable|string|max:20',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,ico|max:5120',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/home_stats');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $data['icon'] = 'uploads/home_stats/' . $filename;
        }

        HomeStat::create($data);

        return redirect()->route('admin.home-stats.index')->with('success', 'Statistic added successfully.');
    }

    public function edit(HomeStat $homeStat)
    {
        return view('admins.pages.home_stats.edit', compact('homeStat'));
    }

    public function update(Request $request, HomeStat $homeStat)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'number' => 'required|string|max:50',
            'suffix' => 'nullable|string|max:20',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,ico|max:5120',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($request->hasFile('icon')) {
            if (!empty($homeStat->icon) && File::exists(public_path($homeStat->icon))) {
                File::delete(public_path($homeStat->icon));
            }
            $file = $request->file('icon');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/home_stats');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $data['icon'] = 'uploads/home_stats/' . $filename;
        } else {
            unset($data['icon']);
        }

        $homeStat->update($data);

        return redirect()->route('admin.home-stats.index')->with('success', 'Statistic updated successfully.');
    }

    public function destroy(HomeStat $homeStat)
    {
        if (!empty($homeStat->icon) && File::exists(public_path($homeStat->icon))) {
            File::delete(public_path($homeStat->icon));
        }

        $homeStat->delete();

        return redirect()->route('admin.home-stats.index')->with('success', 'Statistic deleted successfully.');
    }
}
