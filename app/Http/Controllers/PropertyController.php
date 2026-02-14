<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Unit;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::query()
            ->withCount([
                // count active tenants per property
                'tenancies as tenants_count' => function ($q) {
                    $q->where('status', 'active');
                }
            ])
            ->withSum([
                // sum unpaid invoices per property
                'tenancies as balance_amount' => function ($q) {
                    $q->join('invoices', 'tenancies.id', '=', 'invoices.tenancy_id')
                        ->where('invoices.status', '!=', 'paid');
                }
            ], 'invoices.amount')
            ->latest()
            ->paginate(10);


        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate(
            [
                'name'      => 'required|string|max:255',
                'address'   => 'required|string|max:255',
                'type'      => 'required|string|max:255',
                'occupancy' => 'required|in:vacant,occupied',
            ],
            [
                'name.required' => 'Property name is required.',
                'name.string'   => 'Property name must be a valid text.',
                'name.max'      => 'Property name may not be greater than 255 characters.',

                'address.required' => 'Property address is required.',
                'address.string'   => 'Property address must be a valid text.',
                'address.max'      => 'Property address may not be greater than 255 characters.',

                'type.required' => 'Property type is required.',
                'type.string'   => 'Property type must be a valid text.',
                'type.max'      => 'Property type may not be greater than 255 characters.',

                'occupancy.required' => 'Please select the occupancy status.',
                'occupancy.in'       => 'Occupancy must be either Vacant or Occupied.',
            ]
        );
        Property::create($request->all());

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property created successfully');
    }

    public function edit(Property $property)
    {
        return view('admin.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $property->update($request->all());

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property updated');
    }

    public function destroy(Property $property)
    {
        $property->delete();

        return back()->with('success', 'Property removed');
    }

    public function get_units($property_id)
    {
        $unit = Unit::where('property_id', $property_id)->get();
        return response()->json([
            'count' => $unit->count(),
            'unit' => $unit
        ]);
    }
}
