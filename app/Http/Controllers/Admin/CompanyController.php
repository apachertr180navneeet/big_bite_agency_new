<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
    /**
     * Ensure only Super Admin can access Company Master actions.
     */
    private function authorizeSuperAdmin()
    {
        if (!Helper::isSuperAdmin()) {
            abort(403, 'Only Super Admin can manage companies.');
        }
    }

    /**
     * Company Master index page.
     */
    public function index()
    {
        $this->authorizeSuperAdmin();
        return view('admin.company.index');
    }

    /**
     * Fetch all companies (DataTable server-side JSON).
     */
    public function getall(Request $request)
    {
        $this->authorizeSuperAdmin();

        $query = User::query()
            ->where('role', 'admin')
            ->where('id', '!=', Helper::SUPER_ADMIN_ID);

        if ($request->has('search') && !empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $totalRecords = User::where('role', 'admin')
            ->where('id', '!=', Helper::SUPER_ADMIN_ID)
            ->count();

        $filteredRecords = $query->count();

        $companies = $query
            ->orderBy('id', 'desc')
            ->skip($request->start ?? 0)
            ->take($request->length ?? 10)
            ->get(['id', 'full_name', 'email', 'phone', 'status', 'created_at']);

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $companies,
        ]);
    }

    /**
     * Show Create Company & User Login page.
     */
    public function create()
    {
        $this->authorizeSuperAdmin();
        return view('admin.company.create');
    }

    /**
     * Store a newly created Company (admin user login).
     */
    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $request->validate([
            'full_name' => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|digits_between:10,15|unique:users,phone',
            'password' => 'required|min:6',
            'status' => 'nullable|in:active,inactive',
        ]);

        $parts = preg_split('/\s+/', trim($request->full_name), 2);
        $firstName = $parts[0] ?? $request->full_name;
        $lastName = $parts[1] ?? '';

        $company = new User();
        $company->first_name = $firstName;
        $company->last_name = $lastName;
        $company->full_name = trim($request->full_name);
        $company->slug = Helper::slug('users', $request->full_name);
        $company->email = trim($request->email);
        $company->phone = $request->phone ? trim($request->phone) : null;
        $company->password = Hash::make($request->password);
        $company->role = 'admin';
        $company->status = $request->status ?? 'active';
        $company->save();

        return response()->json([
            'status' => true,
            'message' => 'Company & login user created successfully',
            'data' => $company,
        ]);
    }

    /**
     * Show Edit Company page.
     */
    public function edit($id)
    {
        $this->authorizeSuperAdmin();

        $company = User::where('role', 'admin')
            ->where('id', '!=', Helper::SUPER_ADMIN_ID)
            ->findOrFail($id);

        return view('admin.company.edit', compact('company'));
    }

    /**
     * Update an existing Company & its login credentials.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeSuperAdmin();

        $company = User::where('role', 'admin')
            ->where('id', '!=', Helper::SUPER_ADMIN_ID)
            ->findOrFail($id);

        $request->validate([
            'full_name' => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:users,email,' . $company->id,
            'phone' => 'nullable|digits_between:10,15|unique:users,phone,' . $company->id,
            'password' => 'nullable|min:6',
            'status' => 'nullable|in:active,inactive',
        ]);

        $parts = preg_split('/\s+/', trim($request->full_name), 2);
        $company->first_name = $parts[0] ?? $request->full_name;
        $company->last_name = $parts[1] ?? '';
        $company->full_name = trim($request->full_name);
        $company->slug = Helper::slugUpdate('users', $request->full_name, $company->id);
        $company->email = trim($request->email);
        $company->phone = $request->phone ? trim($request->phone) : null;

        if ($request->filled('password')) {
            $company->password = Hash::make($request->password);
        }

        if ($request->filled('status')) {
            $company->status = $request->status;
        }

        $company->save();

        return response()->json([
            'status' => true,
            'message' => 'Company updated successfully',
            'data' => $company,
        ]);
    }

    /**
     * Change Company status (active / inactive).
     */
    public function changeStatus(Request $request, $id)
    {
        $this->authorizeSuperAdmin();

        $company = User::where('role', 'admin')
            ->where('id', '!=', Helper::SUPER_ADMIN_ID)
            ->findOrFail($id);

        $company->status = $request->status;
        $company->save();

        if ($company->status === 'inactive' && (string) Helper::getSessionCompanyId() === (string) $company->id) {
            Helper::clearSessionCompanyId();
        }

        return response()->json([
            'status' => true,
            'message' => 'Company status updated successfully',
        ]);
    }

    /**
     * Delete Company (soft delete).
     */
    public function delete($id)
    {
        $this->authorizeSuperAdmin();

        $company = User::where('role', 'admin')
            ->where('id', '!=', Helper::SUPER_ADMIN_ID)
            ->findOrFail($id);

        if ((string) Helper::getSessionCompanyId() === (string) $company->id) {
            Helper::clearSessionCompanyId();
        }

        $company->delete();

        return response()->json([
            'status' => true,
            'message' => 'Company deleted successfully',
        ]);
    }

    /**
     * Switch Super Admin session filter to this company and open dashboard.
     */
    public function switchCompany($id)
    {
        $this->authorizeSuperAdmin();

        $company = User::where('role', 'admin')
            ->where('id', '!=', Helper::SUPER_ADMIN_ID)
            ->findOrFail($id);

        Helper::setSessionCompanyId($company->id);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Viewing data for ' . $company->full_name);
    }
}
