<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prescription;
class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.prescriptions', compact('prescriptions'));
    }
}
