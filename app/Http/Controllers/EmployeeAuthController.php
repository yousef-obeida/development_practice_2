<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginEmployeeRequest;
use App\Http\Requests\RegisterEmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmployeeAuthController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('employees.register');
    }

    public function showLoginForm(): View
    {
        return view('employees.login');
    }

    public function register(RegisterEmployeeRequest $request): RedirectResponse
    {
        $employee = Employee::create([
            ...$request->validated(),
            'role' => 'operation',
        ]);
        Auth::guard('employee')->login($employee);
        $request->session()->regenerate();

        return redirect()->route('employees.me');
    }

    public function login(LoginEmployeeRequest $request): RedirectResponse
    {
        if (! Auth::guard('employee')->attempt($request->validated())) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->route('employees.me');
    }

    public function me(): View
    {
        return view('employees.me', ['employee' => Auth::guard('employee')->user()]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('employee')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('employees.login');
    }
}
