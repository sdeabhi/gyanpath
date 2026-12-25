<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class UserController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = User::query();
        $records = $this->applyIndexFilters(
            $query,
            $request,
            ['name', 'email'],
            hasStatus: false,
            exactFilters: [
                'role' => 'role',
                'is_active' => 'is_active',
            ],
            allowedSorts: ['id', 'name', 'updated_at'],
            defaultSort: 'id',
            defaultDirection: 'desc',
        )
            ->paginate($this->perPage($request))
            ->withQueryString();

        if ($request->wantsJson()) {
            return $this->respondPaginated($request, $records, __('admin.nav.users'), []);
        }

        $rows = $records->getCollection()->map(fn (User $item): array => [
            'primary' => $item->name,
            'secondary' => null,
            'cells' => [$item->email, ucfirst($item->role->value)],
            'status' => $item->is_active ? 'active' : 'inactive',
            'updated' => $item->updated_at?->diffForHumans() ?? '—',
            'public_url' => null,
            'edit_url' => route('admin.users.edit', $item),
            'delete_url' => $item->id === $request->user()?->id ? null : route('admin.users.destroy', $item),
        ]);

        return view('admin.modules.index', [
            'title' => __('admin.nav.users'),
            'headers' => [__('admin.modules.name'), __('admin.modules.email'), __('admin.modules.role'), __('admin.modules.status'), __('admin.modules.updated')],
            'records' => $records,
            'rows' => $rows,
            'createUrl' => route('admin.users.create'),
            'filterAction' => route('admin.users.index'),
            'statusOptions' => null,
            'filters' => [
                ['name' => 'role', 'label' => __('admin.form.role'), 'options' => $this->roleOptions()],
                ['name' => 'is_active', 'label' => __('admin.modules.status'), 'options' => ['1' => __('admin.actions.active_only'), '0' => __('admin.actions.inactive_only')]],
            ],
            'sortOptions' => [
                'id' => __('admin.actions.sort_newest'),
                'name' => __('admin.actions.sort_name'),
                'updated_at' => __('admin.actions.sort_updated'),
            ],
            'directionOptions' => $this->sortDirectionOptions(),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['role' => UserRole::Student, 'is_active' => true, 'preferred_locale' => 'en']),
            'roleOptions' => $this->roleOptions(),
            'localeOptions' => $this->localeOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(UserRequest $request): RedirectResponse|JsonResponse
    {
        $user = User::query()->create($request->validated());

        Log::info('Admin created user', [
            'actor_id' => $request->user()?->id,
            'target_user_id' => $user->id,
            'role' => $user->role->value,
            'is_active' => $user->is_active,
            'ip' => $request->ip(),
        ]);

        return $this->respondCreated($request, $user, 'admin.users.index', __('admin.form.user'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'roleOptions' => $this->roleOptions(),
            'localeOptions' => $this->localeOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse|JsonResponse
    {
        $data = $request->validated();

        if ($user->id === $request->user()?->id) {
            if (($data['role'] ?? $user->role->value) !== UserRole::Admin->value || ! ($data['is_active'] ?? true)) {
                Log::warning('Admin blocked self-demotion/deactivation', [
                    'actor_id' => $request->user()?->id,
                    'ip' => $request->ip(),
                ]);

                return $this->respondError($request, 'admin.users.index', __('admin.form.cannot_demote_self'), 422);
            }
        }

        $losingAdmin = $user->role === UserRole::Admin
            && $user->is_active
            && (($data['role'] ?? $user->role->value) !== UserRole::Admin->value || ! ($data['is_active'] ?? true));

        if ($losingAdmin && $this->activeAdminCount() <= 1) {
            Log::warning('Admin blocked demotion/deactivation of last active admin', [
                'actor_id' => $request->user()?->id,
                'target_user_id' => $user->id,
                'ip' => $request->ip(),
            ]);

            return $this->respondError($request, 'admin.users.index', __('admin.form.cannot_remove_last_admin'), 422);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $previousRole = $user->role->value;
        $previousActive = $user->is_active;

        $user->update($data);

        Log::info('Admin updated user', [
            'actor_id' => $request->user()?->id,
            'target_user_id' => $user->id,
            'role_changed' => $previousRole !== $user->role->value ? "{$previousRole}->{$user->role->value}" : null,
            'active_changed' => $previousActive !== $user->is_active ? [$previousActive, $user->is_active] : null,
            'ip' => $request->ip(),
        ]);

        return $this->respondUpdated($request, $user->fresh(), 'admin.users.index', __('admin.form.user'));
    }

    public function destroy(Request $request, User $user): RedirectResponse|JsonResponse
    {
        if ($user->id === $request->user()?->id) {
            Log::warning('Admin blocked self-deletion', [
                'actor_id' => $request->user()?->id,
                'ip' => $request->ip(),
            ]);

            return $this->respondError($request, 'admin.users.index', __('admin.form.cannot_delete_self'), 422);
        }

        if ($user->role === UserRole::Admin && $user->is_active && $this->activeAdminCount() <= 1) {
            Log::warning('Admin blocked deletion of last active admin', [
                'actor_id' => $request->user()?->id,
                'target_user_id' => $user->id,
                'ip' => $request->ip(),
            ]);

            return $this->respondError($request, 'admin.users.index', __('admin.form.cannot_remove_last_admin'), 422);
        }

        $targetId = $user->id;
        $user->delete();

        Log::info('Admin deleted user', [
            'actor_id' => $request->user()?->id,
            'target_user_id' => $targetId,
            'ip' => $request->ip(),
        ]);

        return $this->respondDeleted($request, 'admin.users.index', __('admin.form.user'));
    }

    private function activeAdminCount(): int
    {
        return User::query()
            ->where('role', UserRole::Admin->value)
            ->where('is_active', true)
            ->count();
    }

    /**
     * @return array<string, string>
     */
    private function roleOptions(): array
    {
        $options = [];

        foreach (UserRole::cases() as $role) {
            $options[$role->value] = ucfirst($role->value);
        }

        return $options;
    }

    /**
     * @return array<string, string>
     */
    private function localeOptions(): array
    {
        $options = [];

        foreach (config('gyanpath.locales', []) as $code => $meta) {
            $options[$code] = $meta['name'] ?? strtoupper($code);
        }

        return $options;
    }
}
