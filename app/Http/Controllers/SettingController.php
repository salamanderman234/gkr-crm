<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCategoryRequest;
use App\Http\Requests\SaveDivisionRequest;
use App\Http\Requests\SaveItemStatusRequest;
use App\Http\Requests\SaveTemplateRequest;
use App\Http\Requests\SaveUserRequest;
use App\Http\Requests\UpdateCompanySettingRequest;
use App\Models\Category;
use App\Models\Division;
use App\Models\ItemStatus;
use App\Models\MessageTemplate;
use App\Models\Role;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller {
    public function index(Request $request) {
        $tab = $request->get('tab', 'company');
        $q = trim((string) $request->get('q', ''));
        $perPage = in_array((int) $request->get('per_page', 10), [10, 25, 50], true)
            ? (int) $request->get('per_page', 10)
            : 10;

        $settings = SystemSetting::getMap();
        $templates = MessageTemplate::orderBy('id')->get();
        $divisions = Division::orderBy('id')->get();
        $categories = Category::with('defaultDivision')->orderBy('id')->get();
        $itemStatuses = ItemStatus::orderBy('sort_order')->get();
        $roles = Role::orderBy('id')->get();

        $users = User::with(['role', 'division'])
            ->when($tab === 'users' && $q !== '', function ($qr) use ($q) {
                $qr->where(function ($sub) use ($q) {
                    $sub->where('full_name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhereHas('role', fn ($r) => $r->where('name', 'like', "%{$q}%"))
                        ->orWhereHas('division', fn ($d) => $d->where('name', 'like', "%{$q}%"));
                });
            })
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('settings.index', compact(
            'tab',
            'q',
            'perPage',
            'settings',
            'templates',
            'divisions',
            'categories',
            'itemStatuses',
            'users',
            'roles'
        ));
    }

    public function updateCompany(UpdateCompanySettingRequest $request) {
        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) ($value ?? ''), 'updated_by' => $request->user()->id]
            );
        }

        return redirect()->route('settings.index', ['tab' => 'company'])->with('success', 'Pengaturan perusahaan & penomoran berhasil disimpan.');
    }

    public function saveTemplate(SaveTemplateRequest $request) {
        $validated = $request->validated();

        if (!empty($validated['id'])) {
            MessageTemplate::where('id', $validated['id'])->update([
                'name' => trim($validated['name']),
                'body' => trim($validated['body']),
                'updated_by' => $request->user()->id,
            ]);
        } else {
            $code = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $validated['code'] ?: $validated['name']));
            MessageTemplate::create([
                'code' => trim($code, '_'),
                'name' => trim($validated['name']),
                'body' => trim($validated['body']),
                'updated_by' => $request->user()->id,
            ]);
        }

        return redirect()->route('settings.index', ['tab' => 'templates'])->with('success', 'Template pesan WhatsApp berhasil disimpan.');
    }

    public function saveDivision(SaveDivisionRequest $request) {
        $validated = $request->validated();

        if (!empty($validated['id'])) {
            Division::where('id', $validated['id'])->update([
                'name' => trim($validated['name']),
                'is_active' => $request->boolean('is_active'),
            ]);
        } else {
            $code = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $validated['name']));
            Division::create(['code' => trim($code, '_'), 'name' => trim($validated['name'])]);
        }

        return redirect()->route('settings.index', ['tab' => 'master'])->with('success', 'Data divisi berhasil disimpan.');
    }

    public function saveCategory(SaveCategoryRequest $request) {
        $validated = $request->validated();

        if (!empty($validated['id'])) {
            Category::where('id', $validated['id'])->update([
                'name' => trim($validated['name']),
                'default_division_id' => $validated['default_division_id'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);
        } else {
            $code = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $validated['name']));
            Category::create([
                'code' => trim($code, '_'),
                'name' => trim($validated['name']),
                'default_division_id' => $validated['default_division_id'] ?? null,
            ]);
        }

        return redirect()->route('settings.index', ['tab' => 'master'])->with('success', 'Data kategori berhasil disimpan.');
    }

    public function saveItemStatus(SaveItemStatusRequest $request) {
        $validated = $request->validated();
        $sortOrder = isset($validated['sort_order']) && $validated['sort_order'] !== ''
            ? (int) $validated['sort_order']
            : ((int) (ItemStatus::max('sort_order') ?? 0) + 1);

        if (!empty($validated['id'])) {
            ItemStatus::where('id', $validated['id'])->update([
                'name' => trim($validated['name']),
                'sort_order' => $sortOrder,
                'is_terminal_done' => $request->boolean('is_terminal_done'),
                'is_terminal_cancelled' => $request->boolean('is_terminal_cancelled'),
                'is_active' => $request->boolean('is_active'),
            ]);
        } else {
            $code = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $validated['name']));
            ItemStatus::create([
                'code' => trim($code, '_'),
                'name' => trim($validated['name']),
                'sort_order' => $sortOrder,
                'is_terminal_done' => $request->boolean('is_terminal_done'),
                'is_terminal_cancelled' => $request->boolean('is_terminal_cancelled'),
                'is_active' => true,
            ]);
        }

        return redirect()->route('settings.index', ['tab' => 'master'])->with('success', 'Status item berhasil disimpan.');
    }

    public function createUser() {
        $roles = Role::orderBy('id')->get();
        $divisions = Division::where('is_active', true)->orderBy('id')->get();

        return view('settings.users.create', compact('roles', 'divisions'));
    }

    public function editUser(User $user) {
        $roles = Role::orderBy('id')->get();
        $divisions = Division::where('is_active', true)->orderBy('id')->get();

        return view('settings.users.edit', compact('user', 'roles', 'divisions'));
    }

    public function updateUser(SaveUserRequest $request, User $user) {
        $validated = $request->validated();

        $data = [
            'full_name' => trim($validated['full_name']),
            'email' => strtolower(trim($validated['email'])),
            'role_id' => $validated['role_id'],
            'division_id' => $validated['division_id'] ?? null,
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('settings.index', ['tab' => 'users'])->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function saveUser(SaveUserRequest $request) {
        $validated = $request->validated();

        if (!empty($validated['id'])) {
            $data = [
                'full_name' => trim($validated['full_name']),
                'role_id' => $validated['role_id'],
                'division_id' => $validated['division_id'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ];
            if (!empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }
            User::where('id', $validated['id'])->update($data);
        } else {
            User::create([
                'full_name' => trim($validated['full_name']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password'] ?: 'password123'),
                'role_id' => $validated['role_id'],
                'division_id' => $validated['division_id'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'is_active' => true,
            ]);
        }

        return redirect()->route('settings.index', ['tab' => 'users'])->with('success', 'Data pengguna berhasil disimpan.');
    }
}
