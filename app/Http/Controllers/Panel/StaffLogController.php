<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\StaffLog;
use App\Models\User;
use Illuminate\Http\Request;

class StaffLogController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->query('user_id');
        $aksi = $request->query('aksi');
        $search = trim((string) $request->query('search', ''));

        $query = StaffLog::with('user')->latest('id');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($aksi) {
            $query->where('aksi', $aksi);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('deskripsi', 'like', "%{$search}%")
                    ->orWhere('aksi', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        $actors = User::whereIn('role', ['admin', 'staff'])
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        $actions = StaffLog::select('aksi')
            ->distinct()
            ->orderBy('aksi')
            ->pluck('aksi');

        return view('panel.logs.index', compact('logs', 'actors', 'actions', 'userId', 'aksi', 'search'));
    }
}
