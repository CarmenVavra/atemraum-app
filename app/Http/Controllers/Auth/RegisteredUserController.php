<?php

namespace App\Http\Controllers\Auth;

use App\Actions\SetUpNewUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterUserRequest $request, SetUpNewUser $setUp): RedirectResponse
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']));

        $setUp->handle($user);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('today', absolute: false));
    }
}
