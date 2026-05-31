<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use App\Models\SportType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FieldController extends Controller
{
    public function index(Request $request)
    {
        $query = Field::with('sportType');

        if ($request->filled('sport_type')) {
            $query->where('sport_type_id', $request->sport_type);
        }

        $fields = $query->latest()->paginate(10);
        $sportTypes = SportType::all();

        return view('admin.fields.index', compact('fields', 'sportTypes'));
    }

    public function create()
    {
        $sportTypes = SportType::all();

        return view('admin.fields.create', compact('sportTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sport_type_id' => 'required|exists:sport_types,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'price_per_hour' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'facilities' => 'nullable|array',
            'opening_time' => 'required',
            'closing_time' => 'required',
        ]);

        $data = $request->except('photo', 'facilities');
        $data['facilities'] = $request->facilities ?? [];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('fields', 'public');
        }

        Field::create($data);

        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Field $field)
    {
        $sportTypes = SportType::all();

        return view('admin.fields.edit', compact('field', 'sportTypes'));
    }

    public function update(Request $request, Field $field)
    {
        $request->validate([
            'sport_type_id' => 'required|exists:sport_types,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'price_per_hour' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'facilities' => 'nullable|array',
            'opening_time' => 'required',
            'closing_time' => 'required',
        ]);

        $data = $request->except('photo', 'facilities');
        $data['facilities'] = $request->facilities ?? [];

        if ($request->hasFile('photo')) {
            if ($field->photo) {
                Storage::disk('public')->delete($field->photo);
            }
            $data['photo'] = $request->file('photo')->store('fields', 'public');
        }

        $field->update($data);

        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function destroy(Field $field)
    {
        if ($field->photo) {
            Storage::disk('public')->delete($field->photo);
        }
        $field->delete();

        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }
}
