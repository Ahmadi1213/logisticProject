<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use DataTables;
use Hash;
use DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;



class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::query();
            return Datatables::of($data)
                ->addColumn('action', function ($data) {

                    $html = '<div class="action-buttons" style="display: inline-flex; align-items: center; gap: 10px;">';

                    // Edit button
                    if (Gate::allows('user-edit')) {
                        $html .= '<a href="' . route('users.edit', $data->id) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </a>';
                    }

                    // Delete button
                    $tableId = 'users_table';
                    if (Gate::allows('user-delete')) {
                        $html .= '
                    <form action="' . route('users.destroy', $data->id) . '" method="post" class="inline">
                        <input type="hidden" name="_method" value="DELETE" />
                        <input type="hidden" name="_token" value="' . csrf_token() . '"/>

                        <a style="color:red;cursor: pointer;" onclick="deleteItemAjax(this,' . $tableId . ')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"></path>
                                <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"></path>
                            </svg>
                        </a>
                    </form></div>';
                    }

                    return $html;


                    // $editButton = '<a href="' . route('users.edit', $data->id) . '" class="btn btn-sm btn-primary">Edit</a>';
                    // $deleteButton = '<form action="' . route('users.destroy', $data->id) . '" method="POST" style="display:inline;">
                    //                     ' . csrf_field() . method_field('DELETE') . '
                    //                     <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    //                   </form>';
                    // return $editButton . ' ' . $deleteButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        $roles = Role::all();

        return view('users.index', compact('roles'));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);



        $input = $request->all();
        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);
        $user->assignRole($request->input('roles'));
        return redirect()->route('users.index')->with("success", __('layout.CSuccess'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id); // Fetch the user by ID
        $roles = Role::all(); // Fetch all available roles

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validate input
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id, // Ensure the email is unique but ignores the current user's email
            //    'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);

        // Fetch the user
        $user = User::findOrFail($id);

        // Update the user's details
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // If the password is provided, hash it and update it
        if ($request->input('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();

        // Assign roles to the user
        $user->syncRoles($request->input('roles')); // syncRoles will remove old roles and assign new ones

        return redirect()->route('users.index')->with("success", __('layout.USuccess'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Get the currently authenticated user
        $authUser = auth()->user();
    
        // Find the user by ID
        $user = User::findOrFail($id);
    
        // Check if the user is the same as the logged-in user
        if ($user->id === $authUser->id) {
            return response()->json(['message' => __('layout.CannotDeleteOwnAccount'), 'result' => 0], 400);
        }
    
        // Check if the user exists in other tables
        $tables = [
            'letters',
            'reference_departments',
            'messages'
        ];
    
        foreach ($tables as $table) {
            $referenceExists = DB::table($table)->where('user_id', $id)->exists(); // Assuming 'user_id' is the foreign key column in these tables
    
            if ($referenceExists) {
                return response()->json(['message' => __('layout.UserReferencedInOtherTables'), 'result' => 0], 400);
            }
        }
    
        // Proceed with deletion if no references found
        DB::beginTransaction();
    
        try {
            $user->delete();
            DB::commit();
            return response()->json(['message' => __('layout.DSuccess'), 'result' => 1], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => __('layout.DFailure'), 'result' => 0], 500);
        }
    }
    
}
