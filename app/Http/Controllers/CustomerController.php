<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function approve(Customer $customer)
{
    $customer->update(['is_approved' => true]);

    return back()->with('success', 'Customer approved.');
}
}
