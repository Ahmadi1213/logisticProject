<?php
  
namespace Database\Seeders;
  
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
  
class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
           'role-list',
           'role-create',
           'role-edit',
           'role-delete',
           'role-show',
           'letter-list',
           'letter-create',
           'letter-edit',
           'letter-delete',
           'letter-show',
           'letter-download',
           'letter-display',

           'referenceDepartment-list',
           'referenceDepartment-create',
           'referenceDepartment-edit',
           'referenceDepartment-delete',
           'referenceDepartment-show',

           'message-list',
           'message-create',
           'message-edit',
           'message-delete',
           'message-show',
           
           'backup-list',
           'backup-create',
           'backup-download',
           'backup-delete',
           'backup-restore',
           'backup-upload',

           'fileBackup-list',
           'fileBackup-create',
           'fileBackup-download',
           'fileBackup-delete',
           'fileBackup-restore',
           'fileBackup-upload',

           'dashboard-list',

           'user-list',
           'user-create',
           'user-edit',
           'user-delete',
           'user-show',
          

           
           
        ];
        
        foreach ($permissions as $permission) {
            $check_permission = (new Permission())->where('name', $permission)->first();
            if(!$check_permission){
                Permission::create(['name' => $permission]);
            }
        }

    }
}
