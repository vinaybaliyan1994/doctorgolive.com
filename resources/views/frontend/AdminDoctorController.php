<?php

namespace App\Http\Controllers\admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\DoctorProfile;
use App\Models\Specialization;

class AdminDoctorController extends Controller
{
    public function index()
    {
        $doctors = User::where('role', 'doctor')->with('specializations')->get();
        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $specializations = Specialization::all();
        return view('admin.doctors.create', compact('specializations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'mobile_number' => 'required|unique:users',
            'password' => 'required|min:6',
            'specializations' => 'array|required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_number' => $request->mobile_number,
            'password' => Hash::make($request->password),
            'role' => 'doctor',
        ]);

        DoctorProfile::create([
            'user_id' => $user->id,
            'clinic_address' => $request->clinic_address,
            'consultation_fee' => $request->consultation_fee,
            'experience_years' => $request->experience_years,
            'bio' => $request->bio,
        ]);

        $user->specializations()->attach($request->specializations);

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor added successfully.');
    }

    public function edit(User $doctor)
    {
        $specializations = Specialization::all();
        $doctor->load('doctorProfile', 'specializations');
        return view('admin.doctors.edit', compact('doctor', 'specializations'));
    }

    public function update(Request $request, User $doctor)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $doctor->id,
            'mobile_number' => 'required|unique:users,mobile_number,' . $doctor->id,
            'specializations' => 'array|required',
        ]);

        $doctor->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_number' => $request->mobile_number,
        ]);

        $doctor->doctorProfile->update([
            'clinic_address' => $request->clinic_address,
            'consultation_fee' => $request->consultation_fee,
            'experience_years' => $request->experience_years,
            'bio' => $request->bio,
        ]);

        $doctor->specializations()->sync($request->specializations);

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated.');
    }

    public function destroy(User $doctor)
    {
        $doctor->doctorProfile()->delete();
        $doctor->specializations()->detach();
        $doctor->delete();

        return redirect()->route('admin.doctors.index')->with('success', 'Doctor deleted.');
    }
}

// Next Step: We'll create the Blade views for this controller.
