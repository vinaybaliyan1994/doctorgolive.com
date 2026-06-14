<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Support\Facades\Validator;

class AppointmentController extends Controller
{
    public function bookAppointment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'doctor_id' => 'required|exists:doctors,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits:10',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'message' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }
        // Get the full URL of the form page
        $formPageUrl = $request->fullUrl();
        $previousUrl = url()->previous();

        $dataArray = [
            'doctor_id' => $request->doctor_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'message' => $request->message,
            'page_url' => $previousUrl,
            'status' => 'pending',
        ];
        $appointment = Appointment::create($dataArray);

        $template = 'mail.enquiry';
        $subject = 'Contact Enquiry From' . $request->name . 'For' . $request->booking_title;

        $mailResponse = mailSend($template, $dataArray, $subject);

        return response()->json([
            'success' => true,
            'message' => 'Appointment booked successfully!'
        ]);
    }
}
