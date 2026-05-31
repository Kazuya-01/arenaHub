<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Field;
use App\Models\SportType;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function index(Request $request)
    {
        $query = Field::with('sportType')->where('is_active', true);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('location', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('sport_type')) {
            $query->where('sport_type_id', $request->sport_type);
        }

        if ($request->filled('price_min')) {
            $query->where('price_per_hour', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price_per_hour', '<=', $request->price_max);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $fields = $query->paginate(12);
        $sportTypes = SportType::all();

        return view('user.fields.index', compact('fields', 'sportTypes'));
    }

    public function show(Field $field)
    {
        $field->load('sportType');

        return view('user.fields.show', compact('field'));
    }
}
