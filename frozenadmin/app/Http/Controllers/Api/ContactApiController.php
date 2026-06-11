<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactApiController extends Controller
{
    // Main Contact Form Submission
    public function store(Request $request)
    {
        try {
            $request->validate([
                'full_name' => 'required',
                'email'     => 'required|email',
                'phone'     => 'required',
                'subject'   => 'required',
                'message'   => 'required',
            ]);

            $id = DB::table('contact_infos')->insertGetId([
                'full_name' => $request->full_name,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'subject'   => $request->subject,
                'message'   => $request->message,
                'created_at' => now(),
            ]);

            // Send email notification
            $this->sendAdminNotification($request->all(), $id, 'main');

            return response()->json([
                'success' => true,
                'message' => 'Contact form submitted successfully!'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Contact submission error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error submitting contact form'
            ], 500);
        }
    }

    // Footer Contact Form Submission
    public function storeContact(Request $request)
    {
        try {
            $request->validate([
                'full_name' => 'required',
                'phone'     => 'required',
                'message'   => 'required',
            ]);

            $id = DB::table('contact_footer')->insertGetId([
                'full_name' => $request->full_name,
                'phone'     => $request->phone,
                'message'   => $request->message,
                'created_at' => now(),
            ]);

            // Send email notification for footer contact
            $this->sendAdminNotification($request->all(), $id, 'footer');

            return response()->json([
                'success' => true,
                'message' => 'Contact form submitted successfully!'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Footer contact submission error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error submitting contact form'
            ], 500);
        }
    }

    /**
     * Send email notification to admin
     */
    private function sendAdminNotification($data, $id, $type)
    {
        try {
            $adminEmail = config('app.admin_email', 'admin@example.com');
            
            $subject = $type == 'footer' 
                ? 'New Footer Contact Message from ' . $data['full_name']
                : 'New Contact Message from ' . $data['full_name'];
            
            Mail::send('emails.contact-admin-notification', [
                'data' => $data,
                'id' => $id,
                'type' => $type
            ], function ($message) use ($adminEmail, $subject) {
                $message->to($adminEmail)
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject($subject);
            });

            Log::info('Contact notification sent to: ' . $adminEmail . ' Type: ' . $type);

        } catch (\Exception $e) {
            Log::error('Failed to send contact notification: ' . $e->getMessage());
        }
    }
}