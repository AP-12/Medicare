<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class DistributorController extends Controller
{
    public function index()
    {
        return view('admin.distributors.index');
    }
     public function data(Request $request)
    {
        $query = User::distributors()->with('roles', 'addresses');

        return DataTables::of($query)
            ->addColumn('city', fn($user) => optional($user->addresses->first())->city ?? 'N/A')
            ->addColumn('state', fn($user) => optional($user->addresses->first())->state ?? 'N/A')
            ->addColumn('pincode', fn($user) => optional($user->addresses->first())->pincode ?? 'N/A')
            ->addColumn('action', function ($row) {
                $editUrl = route('admin.distributors.edit', $row->id);
                $deleteUrl = route('admin.distributors.destroy', $row->id);

                return '
                    <div class="d-flex gap-2">
                        <a href="' . $editUrl . '" class="btn btn-sm btn-primary" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="' . $deleteUrl . '" method="POST" class="d-inline" onsubmit="return confirm(\'Are you sure you want to delete this distributor?\')">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                ';
            })

            ->rawColumns(['action'])
            ->make(true);
    }


    public function create()
    {
        return view('admin.distributors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required',
        ]);

        // 1. Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 2. Assign role
        $role = Role::where('name', 'distributor')->first();
        $user->roles()->attach($role->id);

        // 3. Save address
        $user->addresses()->create([
            'address_line_1' => $request->address,
            'address_line_2' => $request->address_line_2,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'country' => $request->country ?? 'India',
        ]);

        return redirect()->route('admin.distributors.index')->with('success', 'Distributor created');
    }

    public function edit(User $distributor)
    {
        return view('admin.distributors.edit', compact('distributor'));
    }

    public function update(Request $request, User $distributor)
    {
        $request->validate([
            'name' => 'required',
            'email' => "required|email|unique:users,email,{$distributor->id}",
        ]);

        $distributor->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update address
        $address = $distributor->addresses()->first();
        $address->update([
            'address_line_1' => $request->address_line_1,
            'address_line_2' => $request->address_line_2,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'country' => $request->country ?? 'India',
        ]);

        return redirect()->route('admin.distributors.index')->with('success', 'Distributor updated');
    }

    public function destroy(User $distributor)
    {
        $distributor->delete();
        return redirect()->route('admin.distributors.index')->with('success', 'Distributor deleted');
    }
}
