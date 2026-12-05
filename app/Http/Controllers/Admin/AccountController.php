<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAccountRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $user = auth()->user();

        return view('admin.account.index', compact('user'));
    }

    /**
     * Update the authenticated user's account
     *
     * @return RedirectResponse
     */
    public function update(UpdateAccountRequest $request)
    {
        $user = auth()->user();
        $data = $request->safe()->except('avatar');

        if ($request->hasfile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('images/profiles');
        }

        $user->update($data);

        return to_route('admin.account.index')->with('message', 'Account Updated');
    }
}
