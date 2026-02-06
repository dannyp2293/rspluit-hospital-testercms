<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $users = User::select('id', 'name', 'username', 'is_active', 'created_at')
                ->orderBy('created_at', 'desc');

            return DataTables::eloquent($users)
                ->addColumn('action', function ($user) {
                    return '<a href="' . route("users.edit", $user->id) . '" class="btn btn-info btn-sm text-white">
                                Edit
                            </a>
                            <a class="btn btn-danger btn-sm text-white button-delete" data-id="' . $user->id . '">Delete</a>';
                })
                ->addColumn('status', function ($user) {
                    $badge = $user->is_active == 1 ? 'badge-success' : 'badge-danger';
                    $status = $user->is_active == 1 ? 'Active' : 'Inactive';
                    return "<span class=\"badge $badge\">$status</span>";
                })
                ->addIndexColumn()
                ->rawColumns(['action', 'status'])
                ->make();
        }

        return view('adminpage.user.index');
    }

    public function create()
    {
        $superAdminRole = User::SUPERADMIN;
        $marketingRole = User::MARKETING;
        $frontOfficeRole = User::FRONTOFFICE;
        $doctorRole = User::DOCTOR;
        $nurseRole = User::NURSE;
        return view('adminpage.user.create', [
            'superAdminRole' => $superAdminRole,
            'marketingRole' => $marketingRole,
            'frontOfficeRole' => $frontOfficeRole,
            'doctorRole' => $doctorRole,
            'nurseRole' => $nurseRole
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'username' => 'required|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success', 'Add new User success!');
    }

    public function edit($id)
    {
        $user = User::find($id);
        $superAdminRole = User::SUPERADMIN;
        $marketingRole = User::MARKETING;
        $frontOfficeRole = User::FRONTOFFICE;
        $doctorRole = User::DOCTOR;
        $nurseRole = User::NURSE;
        return view('adminpage.user.edit', [
            'user' => $user,
            'superAdminRole' => $superAdminRole,
            'marketingRole' => $marketingRole,
            'frontOfficeRole' => $frontOfficeRole,
            'doctorRole' => $doctorRole,
            'nurseRole' => $nurseRole
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|unique:users,username,' . $id,
            'role' => 'required',
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->username = $request->username;
        $user->role = $request->role;

        // Hanya update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Checkbox 'is_active'
        $user->is_active = $request->has('is_active');

        $user->save();

        // Optional: Re-assign role jika sistem kamu pakai spatie/laravel-permission
        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }
}
