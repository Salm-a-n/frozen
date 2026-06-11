<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\ContactEnquiryMail;

class ContactController extends Controller
{
    public function sendMail(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'message' => 'required|string',
        ]);

        // ✅ (Optional) Save to DB using Query Builder
        DB::table('contact_enquiries')->insert([
            'name' => $request->name,
            'phone' => $request->phone,
            'message' => $request->message,
            'created_at' => now(),
        ]);

        // ✅ Send Mail
        Mail::to('gopikainventuratech@gmail.com')
            ->send(new ContactEnquiryMail($request->all()));

        return response()->json([
            'message' => 'Mail sent successfully',
        ]);
    }
}
