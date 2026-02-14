<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use App\Models\Lease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgreementController extends Controller
{
    public function index()
    {
        $agreements = Agreement::with('lease.tenancy.tenant')
            ->latest()
            ->paginate(15);

        return view('admin.agreements.index', compact('agreements'));
    }

    public function create()
    {
        $leases = Lease::with('tenancy.tenant')->get();

        return view('admin.agreements.create', compact('leases'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lease_id' => 'required|exists:leases,id',
            'title'    => 'required|string|max:255',
            'file'     => 'nullable|file|max:5120',
        ]);

        $version = Agreement::where('lease_id', $data['lease_id'])->count() + 1;

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('agreements', 'public');
        }

        Agreement::create([
            'lease_id'  => $data['lease_id'],
            'title'     => $data['title'],
            'file_path' => $path,
            'version'   => $version,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.agreements.index')
            ->with('success', 'Agreement created successfully');
    }

    public function edit(Agreement $agreement)
    {
        return view('admin.agreements.edit', compact('agreement'));
    }

    public function update(Request $request, Agreement $agreement)
    {
        $data = $request->validate([
            'title'  => 'required|string|max:255',
            'status' => 'required',
            'file'   => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('file')) {
                Agreement::create([
                'lease_id' => $agreement->lease_id,
                'title'    => $agreement->title,
                'file_path' => $request->file('file')
                    ->store('agreements', 'public'),
                'version'  => $agreement->version + 1,
                'status'   => 'draft'
            ]);

            return back()->with('success', 'New version created');
        }

        $agreement->update([
            'title'  => $data['title'],
            'status' => $data['status'],
            'signed_at' => $data['status'] === 'signed' ? now() : null,
        ]);

        return redirect()->route('admin.agreements.index')->with('success', 'Agreement updated');
    }

    public function destroy(Agreement $agreement)
    {
        if ($agreement->file_path) {
            Storage::disk('public')->delete($agreement->file_path);
        }

        $agreement->delete();

        return back()->with('success', 'Agreement deleted');
    }

    public function renew(Agreement $agreement)
    {
        $oldLease = $agreement->lease;

        // 1️⃣ Expire old lease
        $oldLease->update(['status' => 'expired']);

        // 2️⃣ Create new lease
        $newLease = $oldLease->replicate();
        $newLease->start_date = now();
        $newLease->end_date = now()->addYear();
        $newLease->status = 'active';
        $newLease->save();

        // 3️⃣ Create new agreement (version reset)
        Agreement::create([
            'lease_id' => $newLease->id,
            'title'    => $agreement->title . ' Renewal',
            'version'  => 1,
            'status'   => 'draft',
        ]);

        return redirect()->route('admin.agreements.index')->with('success', 'Lease renewed successfully');
    }

    public function download(Agreement $agreement)
    {
        return Storage::disk('public')
            ->download($agreement->file_path);
    }
}
