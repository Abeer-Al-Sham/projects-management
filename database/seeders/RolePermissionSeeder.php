<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

$permissions = [
    // Teams
    'create team', 'view teams', 'update team', 'delete team','add Member to team',   'assign create Team',

    // Projects
    'create project', 'view projects', 'update project', 'delete project',
    'assign project manager','assign project member', 

    // Tasks
    'create task', 'view tasks', 'update task', 'delete task',
    'assign tasks', 'update own task',

    // Comments
    'create comment', 'update comment', 'delete comment', 'view comment',

    // Attachments
    'upload attachment', 'delete attachment', 'download attachment',

];


    foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $teamOwner = Role::firstOrCreate(['name' => 'team_owner']);
        $projectManager = Role::firstOrCreate(['name' => 'project_manager']);
        $member = Role::firstOrCreate(['name' => 'member']);


        $admin->syncPermissions(Permission::all());

        $teamOwner->givePermissionTo([
            'create team', 'view teams', 'update team', 'delete team',
            'create project', 'view projects', 'update project', 'delete project',
            'assign project manager', 'add Member to team' ,
        ]);

        $projectManager->givePermissionTo([
              'create project',
            'create task', 'view tasks', 'update task', 'delete task',
            'assign tasks',
            'view projects','assign project member',
             'create comment', 'update comment','delete comment', 'view comment',
            'upload attachment', 'delete attachment', 'download attachment'
            
        ]);


        $member->givePermissionTo([
            'view tasks', 'update own task',
            'view projects',
            'create comment', 'update comment','delete comment', 'view comment',
            'upload attachment', 'download attachment'
        ]);

    }
}
