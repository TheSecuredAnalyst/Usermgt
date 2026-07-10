<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OfficerController extends Controller
{
    public function index()
    {
        $officers = User::orderBy('role')->orderBy('name')->paginate(20);

        return view('admin.officers.index', compact('officers'));
    }

    public function create()
    {
        return view('admin.officers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'assigned_group' => 'nullable|string|max:100',
            'role' => 'required|in:admin,officer',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            ...$data,
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.officers.index')->with('success', 'Account created.');
    }

    public function edit(User $officer)
    {
        return view('admin.officers.edit', ['officer' => $officer]);
    }

    public function update(Request $request, User $officer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$officer->id,
            'phone' => 'nullable|string|max:20',
            'assigned_group' => 'nullable|string|max:100',
            'role' => 'required|in:admin,officer',
            'is_active' => 'boolean',
            'password' => 'nullable|string|min:8',
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $officer->update($data);

        return redirect()->route('admin.officers.index')->with('success', 'Account updated.');
    }

    public function destroy(User $officer)
    {
        $officer->update(['is_active' => false]);

        return back()->with('success', 'Account deactivated.');
    }
}
