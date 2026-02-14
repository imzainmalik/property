<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Property;
use App\Models\Tenancy;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class DocumentController extends Controller
{

    public function index()
    {
        $documents = Document::with('tenant', 'property')->get();
        return view('admin.document.index', compact('documents'));
    }

    public function show(Document $document)
    {
        $documents = Document::where('id', $document)->first();
        return view('admin.document.index', compact('documents'));
    }

    public function create()
    {
        return view('admin.document.create', [
            'tenants'   => User::where('role', 'tenant')->get(),
            'properties' => Property::all(),
            'tenancies' => Tenancy::with(['tenant', 'property'])->get(),
        ]);
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'file'        => 'required|file|max:5120',
            'name'        => 'required|string|max:255',
            'category'    => 'required',
            'tenant_id'   => 'nullable|exists:users,id',
            'property_id' => 'nullable|exists:properties,id',
            'tenancy_id'  => 'nullable|exists:tenancies,id',
        ]);

        $path = $request->file('file')->store('documents', 'public');

        $document = Document::create([
            'name'        => $data['name'],
            'file_path'  => $path,
            'category'   => $data['category'],
            'tenant_id'  => $data['tenant_id'],
            'property_id' => $data['property_id'],
            'tenancy_id' => $data['tenancy_id'],
            'uploaded_by' => auth()->id(),
        ]);

        return response()->json([
            'success'  => true,
            'document' => $document->id,
            'message'  => 'Uploaded successfully'
        ]);
    }

    public function download(Document $document)
    {
        return Storage::disk('public')->download(
            $document->file_path
        );
    }
}
