<?php
    
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use DataTables;
use Validator;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
    
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // function __construct()
    // {
    //      $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index','store']]);
    //      $this->middleware('permission:role-create', ['only' => ['create','store']]);
    //      $this->middleware('permission:role-edit', ['only' => ['edit','update']]);
    //      $this->middleware('permission:role-delete', ['only' => ['destroy']]);
    // }

    public static function middleware(): array
    {
        return [
            // examples with aliases, pipe-separated names, guards, etc:
            // 'role_or_permission:role-list|role-create|role-edit|role-delete',
            // new Middleware('role:author', only: ['index']),
            // new Middleware(\Spatie\Permission\Middleware\RoleMiddleware::using('manager'), except:['show']),
            new Middleware(\Spatie\Permission\Middleware\PermissionMiddleware::using('role-create,role-list'), only:['index','store']),

        ];
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $data = Role::query();
        // dd($data->get());
        if ($request->ajax()) {
            $data = Role::query();
            return Datatables::of($data)
                ->addColumn('action', function ($data) {
                    $html = '<div class="action-buttons" style="display: inline-flex; align-items: center; gap: 10px;">';

                    if (Gate::allows('role-show')) {
                        $html .= '<a href="' . route('roles.show', ['role' => $data->id]) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-info"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    </a>';
                    }

                    // Edit button
                    if (Gate::allows('role-edit')) {
                        $html .= '<a href="' . route('roles.edit', ['role' => $data->id]) . '">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check-square"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                    </a>';
                    }

                    // Delete button
                    $tableId = 'role_table';
                    if (Gate::allows('role-delete')) {
                        $html .= '
                    <form action="' . route('roles.destroy', ['role'=>$data->id]) . '" method="post" class="inline">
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
                    $html.='</div>';
                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('roles.index');
    }

    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): View
    {
        $permissions = Permission::get()->toArray();

        $groupedPermissions = [
            'Roles' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'role-') === 0;
            }),
            'Letters' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'letter-') === 0;
            }),
            'ReferenceDepartments' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'referenceDepartment-') === 0;
            }),
            'Messages' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'message-') === 0;
            }),
            'Backups' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'backup-') === 0;
            }),
            'FileBackups' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'fileBackup-') === 0;
            }),
            'Dashboards' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'dashboard-') === 0;
            }),
            'Users' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'user-') === 0;
            })
        ];
        return view('roles.create',compact('groupedPermissions'));
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): RedirectResponse
    {

        $validator = Validator::make($request->all(), [
        // $this->validate($request, [
            'name' => 'required|unique:roles,name',
            'permission' => 'required',
        ]);

        // if()
        $permissions = $request->get('permission');
        // dd(count($permissions));
        if(!$permissions){
            return redirect()->back()->with('SelectPermission', __('layout.SelectPermission'));
            // return redirect()->route('roles.index')->with("success", __('layout.CSuccess'));

        }

        $permissionsID = array_map(
            function($value) { return (int)$value; },
            $request->input('permission')
        );
        // dd($permissionsID);
    
        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($permissionsID);
    
        return redirect()->route('roles.index')->with("success", __('layout.CSuccess'));
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id): View
{
    // Retrieve the role by ID
    $role = Role::find($id);

    // Fetch the permissions assigned to this role
    $rolePermissions = Permission::join("role_has_permissions", "role_has_permissions.permission_id", "=", "permissions.id")
        ->where("role_has_permissions.role_id", $id)
        ->get()
        ->toArray();

    // Group the assigned permissions based on their category
    $groupedPermissions = [
        'Roles' => array_filter($rolePermissions, function ($permission) {
            return strpos($permission['name'], 'role-') === 0;
        }),
        'Letters' => array_filter($rolePermissions, function ($permission) {
            return strpos($permission['name'], 'letter-') === 0;
        }),
        'ReferenceDepartments' => array_filter($rolePermissions, function ($permission) {
            return strpos($permission['name'], 'referenceDepartment-') === 0;
        }),
        'Messages' => array_filter($rolePermissions, function ($permission) {
            return strpos($permission['name'], 'message-') === 0;
        }),
        'Backups' => array_filter($rolePermissions, function ($permission) {
            return strpos($permission['name'], 'backup-') === 0;
        }),
        'FileBackups' => array_filter($rolePermissions, function ($permission) {
            return strpos($permission['name'], 'fileBackup-') === 0;
        }),
        'Dashboards' => array_filter($rolePermissions, function ($permission) {
            return strpos($permission['name'], 'dashboard-') === 0;
        }),
        'Users' => array_filter($rolePermissions, function ($permission) {
            return strpos($permission['name'], 'user-') === 0;
        })
    ];

    // Return the view with role and grouped permissions data
    return view('roles.show', compact('role', 'groupedPermissions'));
}

    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id): View
    {
        $role = Role::findOrFail($id); // Retrieve the role by ID
        $permissions = Permission::get()->toArray();
    
        $groupedPermissions = [
            'Roles' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'role-') === 0;
            }),
            'Letters' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'letter-') === 0;
            }),
            'ReferenceDepartments' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'referenceDepartment-') === 0;
            }),
            'Messages' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'message-') === 0;
            }),
            'Backups' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'backup-') === 0;
            }),
            'FileBackups' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'fileBackup-') === 0;
            }),
            'Dashboards' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'dashboard-') === 0;
            }),
            'Users' => array_filter($permissions, function($permission) {
                return strpos($permission['name'], 'user-') === 0;
            })
        ];
    
        // Get permissions already assigned to the role
        $rolePermissions = $role->permissions->pluck('id')->toArray(); 
    
        return view('roles.edit', compact('role', 'groupedPermissions', 'rolePermissions'));
    }
    
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
        // $this->validate($request, [
            'name' => 'required',
            'permission' => 'required',
        ]);
    
        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();

        $permissionsID = array_map(
            function($value) { return (int)$value; },
            $request->input('permission')
        );
    
        $role->syncPermissions($permissionsID);
        return redirect()->route('roles.index')->with("success", __('layout.USuccess'));
        
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $id)
    {
        // $loggedInUser = \Auth::user();

        // $role = DB::table('roles')->where('id', $id)->first();

        // if ($role) {
        //     DB::beginTransaction();
        //         DB::table('model_has_roles')
        //             ->where('role_id', $id)
        //             ->where('model_id', '!=', $loggedInUser->id)
        //             ->delete();

        //         DB::table('roles')->where('id', $id)->delete();
        //     DB::commit();
        //     return response()->json(['message' => __('layout.DSuccess'), 'result' => 1], 200);
        // }
        // return response()->json(['message' => 'Role not found or does not exist']);

        $check = DB::table('model_has_roles')->where('role_id', $id)->first();
        if (!$check) {
            DB::beginTransaction();
            DB::table("roles")->where('id', $id)->delete();
            DB::commit();
            return response()->json(['message' => __('layout.DSuccess'), 'result' => 1], 200);
        } else {
            return response()->json(['result' => false, 'message' => __('layout.NoDelete')], 404);
        }
    }
}
