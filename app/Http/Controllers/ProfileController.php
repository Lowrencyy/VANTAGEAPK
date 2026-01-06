<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        return view('dashboards.employee.showprofile', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();

        // ensure arrays kapag null (para di mag error sa blade)
        $user->skills_expertise   = $user->skills_expertise   ?? [];
        $user->technologies_tools = $user->technologies_tools ?? [];
        $user->work_experiences   = $user->work_experiences   ?? [];
        $user->emergency_contact  = $user->emergency_contact  ?? [];

        return view('dashboards.employee.editprofile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            // ✅ Personal Information
            'birthday'       => ['nullable', 'date'],
            'gender'         => ['nullable', 'in:male,female,other'],
            'marital_status' => ['nullable', 'in:single,married,separated,widowed'],
            'nationality'    => ['nullable', 'string', 'max:100'],
            'blood_type'     => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'address'        => ['nullable', 'string', 'max:255'],

            // ✅ Upload Profile Photo
            'profile_photo'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // ✅ Social Links
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'teams_url'    => ['nullable', 'url', 'max:255'],
            'whatsapp'     => ['nullable', 'string', 'max:50'],
            'telegram'     => ['nullable', 'string', 'max:50'],

            // ✅ Skills & Expertise (array of objects)
            // form: skills_expertise[0][name], skills_expertise[0][level]
            'skills_expertise'           => ['nullable', 'array'],
            'skills_expertise.*.name'    => ['nullable', 'string', 'max:80'],
            'skills_expertise.*.level'   => ['nullable', 'string', 'max:30'],

            // ✅ Technologies & Tools (simple array)
            // form: technologies_tools[]
            'technologies_tools'         => ['nullable', 'array'],
            'technologies_tools.*'       => ['nullable', 'string', 'max:80'],

            // ✅ Work Experiences (array of objects)
            // form: work_experiences[0][position] etc
            'work_experiences'                          => ['nullable', 'array'],
            'work_experiences.*.position'               => ['nullable', 'string', 'max:120'],
            'work_experiences.*.company_name'           => ['nullable', 'string', 'max:120'],
            'work_experiences.*.work_start_date'        => ['nullable', 'date'],
            'work_experiences.*.work_end_date'          => ['nullable', 'date'],
            'work_experiences.*.role_responsibilities'  => ['nullable', 'string', 'max:2000'],

            // ✅ Emergency Contact (object)
            // form: emergency_contact[name], emergency_contact[relationship], ...
            'emergency_contact'                 => ['nullable', 'array'],
            'emergency_contact.name'            => ['nullable', 'string', 'max:120'],
            'emergency_contact.relationship'    => ['nullable', 'string', 'max:50'],
            'emergency_contact.phone'           => ['nullable', 'string', 'max:50'],
            'emergency_contact.email'           => ['nullable', 'email', 'max:120'],
            'emergency_contact.address'         => ['nullable', 'string', 'max:255'],
        ]);

        // ✅ PHOTO UPLOAD (create folder + delete old)
        if ($request->hasFile('profile_photo')) {
            // delete old file
            if (!empty($user->profile_photo) && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            // store new file (auto create folder)
            $path = $request->file('profile_photo')->store('employee/profile', 'public');

            $user->profile_photo = $path;
        }

        // ✅ CLEANUP ARRAYS

        // skills_expertise (remove empty names)
        $skills = collect($validated['skills_expertise'] ?? [])
            ->filter(fn ($row) => !empty(trim($row['name'] ?? '')))
            ->map(fn ($row) => [
                'name'  => trim($row['name'] ?? ''),
                'level' => trim($row['level'] ?? ''),
            ])
            ->values()
            ->all();

        // technologies_tools (remove empty)
        $tools = collect($validated['technologies_tools'] ?? [])
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->values()
            ->all();

        // work_experiences (remove rows na totally empty)
        $experiences = collect($validated['work_experiences'] ?? [])
            ->filter(function ($row) {
                $pos = trim($row['position'] ?? '');
                $com = trim($row['company_name'] ?? '');
                return $pos !== '' || $com !== '';
            })
            ->map(fn ($row) => [
                'position'              => trim($row['position'] ?? ''),
                'company_name'          => trim($row['company_name'] ?? ''),
                'work_start_date'       => $row['work_start_date'] ?? null,
                'work_end_date'         => $row['work_end_date'] ?? null,
                'role_responsibilities' => trim($row['role_responsibilities'] ?? ''),
            ])
            ->values()
            ->all();

        // emergency_contact default structure
        $emergency = $validated['emergency_contact'] ?? [];
        $emergency = [
            'name'         => $emergency['name'] ?? null,
            'relationship' => $emergency['relationship'] ?? null,
            'phone'        => $emergency['phone'] ?? null,
            'email'        => $emergency['email'] ?? null,
            'address'      => $emergency['address'] ?? null,
        ];

        // ✅ SAVE SIMPLE FIELDS
        $user->birthday       = $validated['birthday'] ?? $user->birthday;
        $user->gender         = $validated['gender'] ?? $user->gender;
        $user->marital_status = $validated['marital_status'] ?? $user->marital_status;
        $user->nationality    = $validated['nationality'] ?? $user->nationality;
        $user->blood_type     = $validated['blood_type'] ?? $user->blood_type;
        $user->address        = $validated['address'] ?? $user->address;

        // socials
        $user->linkedin_url = $validated['linkedin_url'] ?? $user->linkedin_url;
        $user->teams_url    = $validated['teams_url'] ?? $user->teams_url;
        $user->whatsapp     = $validated['whatsapp'] ?? $user->whatsapp;
        $user->telegram     = $validated['telegram'] ?? $user->telegram;

        // JSON fields
        $user->skills_expertise   = $skills;
        $user->technologies_tools = $tools;
        $user->work_experiences   = $experiences;
        $user->emergency_contact  = $emergency;

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }
}
