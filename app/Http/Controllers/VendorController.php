<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::latest()->paginate(15);
        return view('admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('admin.vendors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Vendor::create($request->all());

        return redirect()
            ->route('admin.vendors.index')
            ->with('success','Vendor created successfully');
    }

    public function edit(Vendor $vendor)
    {
        return view('admin.vendors.edit', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $vendor->update($request->all());

        return redirect()
            ->route('admin.vendors.index')
            ->with('success','Vendor updated');
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->delete();

        return back()->with('success','Vendor deleted');
    }
}
