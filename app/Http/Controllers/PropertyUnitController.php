<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyUnit;

class PropertyUnitController extends Controller
{
    public function index(Request $request)
    {
        if($request->has('id')){
            $units = PropertyUnit::where('property_id', $request->id)
                ->latest()
                ->paginate(15);

        }else{
             $units = PropertyUnit::with('property')
                ->latest()
                ->paginate(15);
        }

        return view('admin.units.index', compact('units'));
    }

    public function create()
    {
        $properties = Property::select('id', 'name', 'address')->get();

        return view('admin.units.create', compact('properties'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_no'     => 'required|string|max:50',
            'bedrooms'    => 'required|integer|min:0',
            'bathrooms'   => 'required|integer|min:0',
            'rent'        => 'required|numeric|min:0',
            'status'      => 'required|in:vacant, occupied, inactive',
        ]);

        PropertyUnit::create($data);

        return redirect()
            ->route('admin.units.index')
            ->with('success', 'Unit created successfully');
    }

    public function edit(PropertyUnit $unit)
    {
        $properties = Property::select('id', 'name')->get();

        return view('admin.units.edit', compact('unit', 'properties'));
    }

    public function update(Request $request, PropertyUnit $unit)
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'unit_no'     => 'required|string|max:50',
            'bedrooms'    => 'required|integer|min:0',
            'bathrooms'   => 'required|integer|min:0',
            'rent'        => 'required|numeric|min:0',
            'status'      => 'required|in:available,occupied,inactive',
        ]);

        $unit->update($data);

        return redirect()
            ->route('admin.units.index')
            ->with('success', 'Unit updated successfully');
    }

    public function destroy(PropertyUnit $unit)
    {
        $unit->delete();

        return back()->with('success', 'Unit deleted successfully');
    }
}
