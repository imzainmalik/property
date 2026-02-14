<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('tenancy.tenant')->latest()->paginate(10);
        return view('admin.invoices.index', compact('invoices'));
    }
}

