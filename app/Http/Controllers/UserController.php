<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Company;
use App\Models\ProjectApplication;
use App\Models\ProjectDocument;
use App\Models\ProjectProgress;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:manage_users')->except(['show']);
    }

    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('company', 'roles')->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        $companies = Company::where('status', 'active')->get();
        $roles = Role::all();

        return view('users.create', compact('companies', 'roles'));
    }

    public function store(StoreUserRequest $request): JsonResponse|RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        if ($request->has('role')) {
            $user->assignRole($request->role);
        }
        $this->recordActivity('Pengguna dibuat', "Pengguna #{$user->id} ditambahkan.");

        return $this->modalRedirect(redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.'));
    }

    public function show(User $user): View
    {
        $this->authorize('view', $user);

        $user->load('company', 'roles', 'projects');
        $activityCount = $user->activityLogs()->count();
        $activityLogs = $user->activityLogs()->latest()->orderByDesc('id')->limit(10)->get();

        return view('users.show', compact('user', 'activityCount', 'activityLogs'));
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        $companies = Company::where('status', 'active')->get();
        $roles = Role::all();
        $userRole = $user->roles->first();

        return view('users.edit', compact('user', 'companies', 'roles', 'userRole'));
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $request->validated();

        if (isset($data['password']) && $data['password']) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        if ($request->has('role')) {
            $user->syncRoles($request->role);
        }
        $this->recordActivity('Pengguna diperbarui', "Pengguna #{$user->id} diperbarui.");

        return $this->modalRedirect(redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil diperbarui.'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        ProjectApplication::deleteStoredFilesForUser($user);
        ProjectDocument::deleteStoredFilesForUser($user);
        ProjectProgress::deleteStoredFilesForUser($user);
        DB::transaction(function () use ($user): void {
            $user->notifications()->delete();
            $user->delete();
        });
        $this->recordActivity('Pengguna dihapus', "Pengguna #{$user->id} dihapus.");

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
