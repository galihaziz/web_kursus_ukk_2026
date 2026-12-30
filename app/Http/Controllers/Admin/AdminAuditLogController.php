<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuditLogController extends Controller
{
    // Tampilkan log audit
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = strtolower(trim((string) $request->query('role', 'semua')));
        $dateFrom = trim((string) $request->query('dari', ''));
        $dateTo = trim((string) $request->query('sampai', ''));

        $query = Log::query()
            ->with('user')
            ->latest('created_at')
            ->latest('id');

        if ($search !== '') {
            // Saring aktivitas pengguna
            $query->where(function ($builder) use ($search) {
                $builder->where('activity', 'like', "%{$search}%")
                    // Saring profil pengguna
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('nama', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%")
                            ->orWhere('gmail', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($roleFilter, User::ROLES, true)) {
            // Saring role pengguna
            $query->whereHas('user', function ($userQuery) use ($roleFilter) {
                $userQuery->where('role', $roleFilter);
            });
        }

        if ($dateFrom !== '') {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $logs = $query->paginate(10)->withQueryString();

        return view('pages.admin.audit-logs.index', [
            'logs' => $logs,
            'search' => $search,
            'roleFilter' => $roleFilter,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'totalLog' => Log::count(),
            'logHariIni' => Log::whereDate('created_at', today())->count(),
            'penggunaAktif' => Log::distinct('id_user')->count('id_user'),
        ]);
    }
}
