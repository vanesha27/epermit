<?php

namespace App\Traits;

use App\Models\ActionHistory;
use Illuminate\Support\Facades\Auth;

trait ActionLogger
{
    public function logAction($action, $description = null, $module = null)
    {
        $user = Auth::user(); // Pakai facade Auth
        $userName = $user ? $user->nama_depan . ' ' . $user->nama_belakang : 'Guest';

        ActionHistory::create([
            'user_name'   => $userName,
            'action'      => $action,
            'description' => $description,
            'module'      => $module,
        ]);
    }
}