<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Prescription;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalContacts = Contact::count();
        $totalPrescriptions = Prescription::count();

        return view('admin.dashboard', compact('totalContacts', 'totalPrescriptions'));
    }
}
