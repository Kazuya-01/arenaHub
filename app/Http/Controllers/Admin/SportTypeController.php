<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SportTypeController extends Controller
{
    public function index()
    {
        $sportTypes = SportType::withCount('fields')->latest()->paginate(10);

        return view('admin.sport-types.index', compact('sportTypes'));
    }

    public function create()
    {
        return view('admin.sport-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sport_types',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
        ]);

        SportType::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon,
        ]);

        return redirect()->route('admin.sport-types.index')
            ->with('success', 'Jenis olahraga berhasil ditambahkan.');
    }

    public function edit(SportType $sportType)
    {
        return view('admin.sport-types.edit', compact('sportType'));
    }

    public function update(Request $request, SportType $sportType)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sport_types,name,'.$sportType->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
        ]);

        $sportType->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon,
        ]);

        return redirect()->route('admin.sport-types.index')
            ->with('success', 'Jenis olahraga berhasil diperbarui.');
    }

    public function destroy(SportType $sportType)
    {
        if ($sportType->fields()->count() > 0) {
            return back()->withErrors(['delete' => 'Tidak dapat menghapus jenis olahraga yang masih memiliki lapangan.']);
        }

        $sportType->delete();

        return redirect()->route('admin.sport-types.index')
            ->with('success', 'Jenis olahraga berhasil dihapus.');
    }
}
