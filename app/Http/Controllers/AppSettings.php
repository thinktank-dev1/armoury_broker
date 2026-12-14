<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class AppSettings extends Controller
{
    public function maintenance_mode(){
        abort_unless(auth()->user()->role->name == "admin", 403);

        $currentStatus = DB::table('app_settings')
            ->where('key', 'maintenance_mode')
            ->value('value');

        $newStatus = $currentStatus === '1' ? '0' : '1';

        DB::table('app_settings')->updateOrInsert(
            ['key' => 'maintenance_mode'],
            [
                'value' => $newStatus,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return redirect('dashboard');
    }
}
