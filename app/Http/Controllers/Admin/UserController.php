<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    use InteractsWithAdminCrud;

    public function index(Request $request): View|JsonResponse
    {
        $query = User::query()->latest('id');
        $records = $this->applyIndexFilters($query, $request, ['name', 'email'], hasStatus: false)
            ->paginate($this->perPage())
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

    public function store(UserRequest $request): RedirectResponse
    {
        User::query()->create($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('admin.actions.created', ['item' => 'User']));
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

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('admin.actions.updated', ['item' => 'User']));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()?->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', __('admin.form.cannot_delete_self'));
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('admin.actions.deleted', ['item' => 'User']));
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
