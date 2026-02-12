<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SubadminController extends Controller
{
    // Define the available roles
    private $roles = [
        "admin",
        "Customer Executive",
        "Quality Check",
        "Procurement Associate",
        "Bdm",
        "Price Discovery",
        "Car Jockey",
        "Senior Retail Associate",
        "Retail Associate",
        "Drm",
        "Manager",
        "Operation Manager",
        "Sales Team Leader",
        "Kam",
        "Admin Support",
        "Legal Check",
        "Accounts",
        "Digital Maketer",
        "Drm Manager",
        "Customer Associate",
        "user",
        "subadmin"
    ];

    /**
     * Display a listing of all users to manage subadmins.
     */
    public function index(Request $request)
    {
        // Fetch all users except the current authenticated user to prevent self-deletion
        $query = User::where('id', '!=', auth()->id())->orderBy('id', 'desc');

        // Apply Role Filter if selected
        if ($request->has('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        }

        $users = $query->get();
        $roles = $this->roles; // Pass roles to view for filter dropdown

        return view('admin.subadmins.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new subadmin.
     */
    public function create()
    {
        $roles = $this->roles;
        return view('admin.subadmins.create', compact('roles'));
    }

    /**
     * Store a newly created subadmin in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|numeric|digits:10|unique:users,phone',
            'address' => 'required|string|max:500',
            'role' => 'required|string', // Validate role selection
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->role = $request->role; // Assign selected role

        // Generate a random password or use default
        $password = $request->password ?? '123456';
        $user->password = Hash::make($password);

        // Generate generic code
        $lastUser = User::orderBy('id', 'desc')->first();
        $nextId = $lastUser ? $lastUser->id + 1 : 1;
        $user->code = 'CRM-' . (100 + $nextId);

        // Default values
        $user->is_verified = 1;
        $user->is_active = 1;
        $user->active_status = 0;
        $user->flag = '0';

        $user->save();

        return redirect()->route('admin.subadmins.index')->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = $this->roles;
        return view('admin.subadmins.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($id)],
            'phone' => ['required', 'numeric', 'digits:10', Rule::unique('users', 'phone')->ignore($id)],
            'address' => 'required|string|max:500',
            'role' => 'required|string', // Validate role
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->role = $request->role; // Update role
        $user->save();

        return redirect()->route('admin.subadmins.index')->with('success', 'Profile updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.subadmins.index')->with('success', 'User deleted successfully.');
    }
}
