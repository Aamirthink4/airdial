<?php

namespace App\Http\Controllers\Admin;

use App\Models\Enquiry;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EnquiryController extends Controller
{
    public function index()
    {
        $enquiry = Enquiry::latest()->get();
        return view('admin.enquiry.index', compact('enquiry'));
    }
    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();
        return redirect()->route('enquiry.index')->with('success', 'Enquiry deleted successfully.');
    }
}