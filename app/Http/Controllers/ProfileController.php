<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        // if you use these text fields
        $skills = $user->skills_text ?? '';
        $workHistory = $user->work_history_text ?? '';

        return view('dashboards.employee.showprofile', compact('user', 'skills', 'workHistory'));
        // NOTE: match your blade path. You are using resources/views/dashboards/employee/showprofile.blade.php
    }

    public function updatePersonal(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['sometimes', 'nullable', 'email', 'max:255'], // <-- FIX (not required)
            'phone'          => ['nullable', 'string', 'max:50'],
            'location'       => ['nullable', 'string', 'max:255'],
            'dob'            => ['nullable', 'date'],
            'gender'         => ['nullable', 'string', 'max:50'],
            'marital_status' => ['nullable', 'string', 'max:50'],
            'nationality'    => ['nullable', 'string', 'max:100'],
            'blood_type'     => ['nullable', 'string', 'max:10'],
            'address'        => ['nullable', 'string', 'max:1000'],
        ]);

        // fallback: if email not sent, keep current
        $data['email'] = $data['email'] ?? $user->email;

        $user->update($data);

        return back()->with('success', 'Personal info updated.');
    }

    public function updateEmployment(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'employee_id'      => ['nullable', 'string', 'max:50'],
            'department'       => ['nullable', 'string', 'max:100'],
            'position'         => ['nullable', 'string', 'max:100'],
            'joined_date'      => ['nullable', 'date'],
            'team'             => ['nullable', 'string', 'max:100'],
            'reporting_to'     => ['nullable', 'string', 'max:100'],
            'work_mode'        => ['nullable', 'string', 'max:50'],
            'shift_schedule'   => ['nullable', 'string', 'max:100'],
            'employment_type'  => ['nullable', 'string', 'max:100'],
        ]);

        $user->update($data);

        return back()->with('success', 'Employment details updated.');
    }

    public function updateSkills(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'skills_text' => ['nullable', 'string', 'max:5000'],
        ]);

        $user->update($data);

        return back()->with('success', 'Skills updated.');
    }

    public function updateWorkHistory(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'work_history_text' => ['nullable', 'string', 'max:8000'],
        ]);

        $user->update($data);

        return back()->with('success', 'Work history updated.');
    }

    public function updateEmergency(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'emergency_name'         => ['nullable', 'string', 'max:255'],
            'emergency_relationship' => ['nullable', 'string', 'max:100'],
            'emergency_phone'        => ['nullable', 'string', 'max:50'],
            'emergency_email'        => ['nullable', 'email', 'max:255'],
            'emergency_address'      => ['nullable', 'string', 'max:1000'],
        ]);

        $user->update($data);

        return back()->with('success', 'Emergency contact updated.');
    }

    public function edit()
    {
        $user = Auth::user();

        // kung may relations ka like skills, emergencyContact, workHistory etc
        // $user->load(['skills', 'emergencyContact', 'workHistories']);

        return view('profile.edit', compact('user'));
    }

    
  public function update(Request $request)
{
    $user = auth()->user(); // or $user = User::findOrFail($id);

    // ✅ Validate lahat ng editable fields
    $validated = $request->validate([
        // -------------------------
        // PERSONAL INFORMATION
        // -------------------------
        'birthday'       => ['nullable', 'date'],
        'gender'         => ['nullable', 'in:male,female,other'],
        'marital_status' => ['nullable', 'in:single,married,separated,widowed'],
        'nationality'    => ['nullable', 'string', 'max:100'],
        'blood_type'     => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
        'address'        => ['nullable', 'string', 'max:255'], // pwede mo i-map sa location column mo

        // -------------------------
        // UPLOAD PROFILE PHOTO
        // -------------------------
        'profile_photo'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

        // -------------------------
        // SOCIAL LINKS
        // -------------------------
        'linkedin_url' => ['nullable', 'url', 'max:255'],
        'teams_url'    => ['nullable', 'url', 'max:255'],
        'whatsapp'     => ['nullable', 'string', 'max:50'],  // number/username
        'telegram'     => ['nullable', 'string', 'max:50'],  // username/link

        // -------------------------
        // SKILLS & TOOLS
        // (Option A) array inputs: skills[] tools[]
        // (Option B) comma string: skills_csv tools_csv
        // -------------------------
        'skills'        => ['nullable', 'array'],
        'skills.*'      => ['nullable', 'string', 'max:80'],

        'tools'         => ['nullable', 'array'],
        'tools.*'       => ['nullable', 'string', 'max:80'],

        'skills_csv'    => ['nullable', 'string'],
        'tools_csv'     => ['nullable', 'string'],

        // -------------------------
        // WORK HISTORY (array of entries)
        // name attributes sa form:
        // work_history[0][position], work_history[0][company], etc
        // -------------------------
        'work_history'                  => ['nullable', 'array'],
        'work_history.*.position'       => ['nullable', 'string', 'max:120'],
        'work_history.*.company'        => ['nullable', 'string', 'max:120'],
        'work_history.*.start_date'     => ['nullable', 'date'],
        'work_history.*.end_date'       => ['nullable', 'date'],
        'work_history.*.is_current'     => ['nullable', 'boolean'],
        'work_history.*.description'    => ['nullable', 'string', 'max:500'],

        // -------------------------
        // EMERGENCY CONTACT
        // -------------------------
        'emergency_contact_name'         => ['nullable', 'string', 'max:120'],
        'emergency_contact_relationship' => ['nullable', 'string', 'max:50'],
        'emergency_contact_phone'        => ['nullable', 'string', 'max:50'],
        'emergency_contact_email'        => ['nullable', 'email', 'max:120'],
        'emergency_contact_address'      => ['nullable', 'string', 'max:255'],
    ]);

    // ✅ Handle profile photo upload
    if ($request->hasFile('profile_photo')) {
        // delete old (optional)
        if (!empty($user->profile_photo) && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        // store new
        $path = $request->file('profile_photo')->store('profile-photos', 'public');

        // save path (example column: profile_photo)
        $user->profile_photo = $path;
    }

    // ✅ Personal info mapping
    $user->birthday       = $validated['birthday'] ?? $user->birthday;
    $user->gender         = $validated['gender'] ?? $user->gender;
    $user->marital_status = $validated['marital_status'] ?? $user->marital_status;
    $user->nationality    = $validated['nationality'] ?? $user->nationality;
    $user->blood_type     = $validated['blood_type'] ?? $user->blood_type;

    // Address: kung location column mo gamit, palitan mo dito
    // ex: $user->location = $validated['address'] ?? $user->location;
    $user->address = $validated['address'] ?? $user->address;

    // ✅ Socials
    $user->linkedin_url = $validated['linkedin_url'] ?? $user->linkedin_url;
    $user->teams_url    = $validated['teams_url'] ?? $user->teams_url;
    $user->whatsapp     = $validated['whatsapp'] ?? $user->whatsapp;
    $user->telegram     = $validated['telegram'] ?? $user->telegram;

    // ✅ Skills & Tools
    // Priority: array input > csv input
    $skills = $request->input('skills', null);
    $tools  = $request->input('tools', null);

    if (is_null($skills) && $request->filled('skills_csv')) {
        $skills = array_map('trim', explode(',', $request->skills_csv));
    }
    if (is_null($tools) && $request->filled('tools_csv')) {
        $tools = array_map('trim', explode(',', $request->tools_csv));
    }

    // normalize: remove empty + unique
    $skills = is_array($skills) ? array_values(array_unique(array_filter($skills))) : [];
    $tools  = is_array($tools) ? array_values(array_unique(array_filter($tools))) : [];

    // store as JSON columns (recommended)
    $user->skills = $skills;
    $user->tools  = $tools;

    // ✅ Work History (store as JSON)
    // normalize: ensure array
    $workHistory = $request->input('work_history', []);
    if (!is_array($workHistory)) $workHistory = [];

    // optional cleanup: remove empty rows
    $workHistory = array_values(array_filter($workHistory, function ($row) {
        $pos = trim($row['position'] ?? '');
        $com = trim($row['company'] ?? '');
        return $pos !== '' || $com !== '';
    }));

    $user->work_history = $workHistory;

    // ✅ Emergency Contact (store as JSON)
    $user->emergency_contact = [
        'name'         => $validated['emergency_contact_name'] ?? null,
        'relationship' => $validated['emergency_contact_relationship'] ?? null,
        'phone'        => $validated['emergency_contact_phone'] ?? null,
        'email'        => $validated['emergency_contact_email'] ?? null,
        'address'      => $validated['emergency_contact_address'] ?? null,
    ];

    $user->save();

    return back()->with('success', 'Profile updated successfully!');
}
}
