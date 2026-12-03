<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Student;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Production v1 — School/Course dropdowns only.
     * Source: config/dkut_programmes.php (no Nursing, no free text).
     */
    public function create(): View
    {
        $programmes = config('dkut_programmes', []);

        $counties = DB::table('locations')
            ->where('level', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();

        $towns = DB::table('locations')
            ->where('level', 3)
            ->select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();

        return view('auth.register', [
            'programmes' => $programmes,
            'counties'   => $counties,
            'towns'      => $towns,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'company_email' => $request->filled('company_email') ? strtolower(trim((string) $request->input('company_email'))) : null,
        ]);

        $programmes = config('dkut_programmes', []);
        $allCourses = collect($programmes)->flatten()->toArray();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'string', 'in:student,company'],
            // Student — dropdowns only, no reg_no/phone/year
            'school'     => ['required_if:role,student', 'nullable', 'string', 'in:'.implode(',', array_keys($programmes))],
            'course'     => ['required_if:role,student', 'nullable', 'string', 'in:'.implode(',', $allCourses)],
            'county_id'  => ['nullable', 'integer', 'exists:locations,id'],
            'town_id'    => ['nullable', 'integer', 'exists:locations,id'],
            // Company
            'company_name' => ['required_if:role,company', 'nullable', 'string', 'max:255', 'unique:companies,name'],
            'alias'        => ['nullable', 'string', 'max:100', 'unique:companies,alias'],
            'street'       => ['nullable', 'string', 'max:255'],
            'building'     => ['nullable', 'string', 'max:255'],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name'     => trim((string) $validated['name']),
                'email'    => $validated['email'],
                'password' => Hash::make((string) $validated['password']),
                'role'     => $validated['role'] === 'company' ? 'industry' : 'student',
            ]);

            match ($validated['role']) {
                'student' => Student::create([
                    'user_id' => $user->id,
                    'school'  => $validated['school'],
                    'course'  => $validated['course'],
                    'county_id' => $validated['county_id'] ?? null,
                    'town_id'   => $validated['town_id'] ?? null,
                ]),
                'company' => Company::create([
                    'user_id' => $user->id,
                    'name'    => trim((string) $validated['company_name']),
                    'alias'   => isset($validated['alias']) ? trim((string) $validated['alias']) : null,
                    'county_id' => $validated['county_id'] ?? null,
                    'town_id'   => $validated['town_id'] ?? null,
                    'street'  => isset($validated['street']) ? trim((string) $validated['street']) : null,
                    'building'=> isset($validated['building']) ? trim((string) $validated['building']) : null,
                    'vetting_status' => 'pending',
                ]),
                default => null,
            };

            return $user;
        });

        event(new Registered($user));

        return redirect()->route('login')->with('status', 'Registration complete — verified.');
    }

    public function getTowns(int $countyId)
    {
        $towns = DB::table('locations')
            ->where('level', 3)
            ->where('parent_id', $countyId)
            ->select(['id', 'name'])
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($towns);
    }
}
