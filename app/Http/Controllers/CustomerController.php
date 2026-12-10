<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginCustomerRequest;
use App\Http\Requests\RegisterCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('customer.register');
    }

    public function showLoginForm(): View
    {
        return view('customer.login');
    }

    public function register(RegisterCustomerRequest $request): RedirectResponse
    {
        $customer = Customer::create($request->validated());
        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        return redirect()->route('customer.me');
    }

    public function login(LoginCustomerRequest $request): RedirectResponse
    {
        if (! Auth::guard('customer')->attempt($request->validated())) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->route('customer.me');
    }

    public function me(): View
    {
        return view('customer.me', ['customer' => Auth::guard('customer')->user()]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }
}
