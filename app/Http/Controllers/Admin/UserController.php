<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private $pagerecords;
    private $prefix = 'admin.';
    private $folder = 'users.';

    public function __construct()
    {
        $this->pagerecords = config('constants.ADMIN_PAGE_RECORDS');
    }

    // Index Function
    public function index(Request $request)
    {
        $page = $request->page;

        $rows = User::with('role')
            ->latest()
            ->paginate($this->pagerecords, ['*'], 'page', $page);

        $data = [
            'rows' => $rows
        ];

        return view($this->prefix . $this->folder . 'index')->with($data);
    }

    // Details / Profile Function
    public function details($uuid)
    {
        $user = User::with('role')
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view(
            $this->prefix . $this->folder . 'details',
            compact('user')
        );
    }

    // Change Password Function
    public function changePassword(Request $request, $uuid)
    {
        try {

            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);

            $user = User::where('uuid', $uuid)->firstOrFail();

            $user->password = Hash::make($request->password);
            $user->save();

            return redirect()
                ->back()
                ->with('success', 'Password changed successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {

            return redirect()
                ->back()
                ->withErrors($e->errors(), 'changePassword');
        } catch (\Throwable $e) {

            Log::error('Password change failed', [
                'uuid'  => $uuid,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Create Or Edit Function
    public function createoredit($uuid = null)
    {
        $user = null;

        if ($uuid) {

            $user = User::where('uuid', $uuid)->firstOrFail();
        }

        $roles = Role::orderBy('name')->get();

        return view(
            $this->prefix . $this->folder . 'createoredit',
            compact('user', 'roles')
        );
    }

    // Save Or Update Function
    public function saveOrUpdate(Request $request, $uuid = null)
    {
        try {

            $rules = [

                'name' => 'required|string|max:255',

                'username' => [
                    'nullable',
                    'string',
                    'max:255',
                    Rule::unique('users')->ignore($uuid, 'uuid'),
                ],

                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users')->ignore($uuid, 'uuid'),
                ],

                'phone' => 'nullable|string|max:20',

                'role_id' => 'required|exists:roles,id',

                'password' => [
                    $uuid ? 'nullable' : 'required',
                    'string',
                    'min:8',
                ],

                'is_active' => 'nullable|boolean',
            ];

            $validated = $request->validate($rules);

            $validated['is_active'] = $request->boolean('is_active');

            if (empty($validated['password'])) {
                unset($validated['password']);
            }

            $uuid = $uuid ?: Str::uuid()->toString();

            $existingUser = User::where('uuid', $uuid)->first();

            User::updateOrCreate(
                ['uuid' => $uuid],
                $validated
            );

            return redirect()
                ->route('admin.users.index')
                ->with(
                    'success',
                    $existingUser
                        ? 'User updated successfully!'
                        : 'User created successfully!'
                );
        } catch (\Throwable $e) {

            Log::error('User save/update failed', [
                'uuid'  => $uuid,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // Destroy Function
    public function destroy(string $uuid): RedirectResponse
    {
        try {

            $user = User::where('uuid', $uuid)->first();

            if (!$user) {

                return redirect()
                    ->back()
                    ->with('error', 'Record not found.');
            }

            if (Auth::guard('admin')->id() === $user->id) {

                return redirect()
                    ->back()
                    ->with('error', 'You cannot delete your own account.');
            }

            $user->delete();

            return redirect()
                ->back()
                ->with('success', 'Record deleted successfully.');
        } catch (\Throwable $e) {

            Log::error('Delete failed', [
                'uuid'  => $uuid,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Toggle Status Function
    public function togglestatus(string $uuid)
    {
        try {

            $user = User::where('uuid', $uuid)->firstOrFail();

            if (Auth::guard('admin')->id() === $user->id) {

                return response()->json([
                    'success' => false,
                    'message' => 'You cannot deactivate your own account.'
                ], 422);
            }

            $user->is_active = !$user->is_active;

            $user->save();

            return response()->json([
                'success' => true,
                'status'  => $user->is_active
            ]);
        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Status update failed'
            ], 500);
        }
    }
}
