<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\StoreEnquiry;
use Illuminate\Http\Request;
use App\Models\BookingDetail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;


class MailController extends Controller
{
    //
    function bookNow(Request $request)
    {

        // return $request->all();
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'number' => 'required|digits_between:9,13',
        ]);
        //Check for validation
        if ($validator->fails()) {
            //return Redirect::back()->withErrors($validator)->withInput();
            return response()->json(['msg' => 'all fields are required', 'status' => false]);
        } else {
            $catCreate = new Enquiry();
            $catCreate->name = $request->name;
            $catCreate->email = $request->email;
            $catCreate->phone = $request->number;
            $catCreate->subject = $request->subject;
            $catCreate->message = $request->message;

            if ($catCreate->save()) {

                Mail::send(
                    'mail.booking',
                    array(
                        'name' => $request->get('name'),
                        'number' => $request->get('number'),
                        'email' => $request->get('email'),
                        'subject' => $request->get('subject'),
                        'msg' => $request->get('message'),
                    ),
                    function ($message) use ($request) {
                        $emails = array('info@domain.com');
                        $message->from('info@domain.com');
                        $message->to($emails)->subject($request->name . ' - Mail From PVR-fabrication booking Pages');
                    }
                );
                return response()->json(['msg' => 'Mai Send Successfully', 'status' => true]);
            }
        }
    }



    //
    function SendEnquiry(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'subject' => 'required',
        ]);
        //Check for validation
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
            // return redirect('/category')->withErrors($validator);
        } else {
            // Get the full URL of the form page
            $formPageUrl = $request->fullUrl();
            $previousUrl = url()->previous();

            $dataArray = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'subject' => $request->subject,
                'enq_message' => $request->message,
                'type' => 'contact_us',
                'page_url' => $previousUrl,

            ];

            $template = 'mail.enquiry';
            $subject = 'Contact Enquiry From' . $request->name . 'For' . $request->booking_title;

            $mailResponse = mailSend($template, $dataArray, $subject);
            // return $mailResponse; //1 ok
            // Insert or update the location record
            $response = Enquiry::updateOrCreate($dataArray);

            if ($response) {
                return redirect('/thanks')->with('success', 'Location details added/updated successfully.');
            }
        }
    }
}
