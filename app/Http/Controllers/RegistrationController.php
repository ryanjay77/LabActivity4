<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // Show homepage
    public function index() {
        return view('home');
    }

    // Show registration form
    public function showForm() {
        return view('register');
    }

    // Handle form submission
    public function submitForm(Request $request) {
        // Validation
        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'age' => 'required|numeric|min:1',
        ]);

        // Pass validated data to success page
        return view('success', ['data' => $validated]);
    }
}
