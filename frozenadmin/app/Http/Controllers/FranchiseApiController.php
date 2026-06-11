<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Franchise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class FranchiseApiController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'full_name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:255',
                'city' => 'required|string|max:255',
                'country' => 'required|string|max:255',
                'has_capital' => 'required|string',
                'budget' => 'required|string',
                'ownership_type' => 'required|string',
                'preferred_location' => 'required|string|max:255',
                'has_location' => 'required|string',
                'location_description' => 'nullable|string',
                'store_size' => 'required|string',
                'has_experience' => 'required|string',
                'experience_description' => 'nullable|string',
                'owned_business' => 'required|string',
                'reason' => 'required|string',
                'timeline' => 'required|string',
                'linkedin' => 'nullable|url',
                'comments' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation errors',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Create franchise record
            $franchise = Franchise::create($validator->validated());

            // Send email notification ONLY to admin
            $this->sendAdminNotification($franchise);

            // NO user confirmation email

            return response()->json([
                'status' => true,
                'message' => 'Franchise application submitted successfully!',
                'data' => $franchise
            ], 201);

        } catch (\Exception $e) {
            Log::error('Franchise submission error: ' . $e->getMessage());
            
            return response()->json([
                'status' => false,
                'message' => 'Error submitting application',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send email notification ONLY to admin
     */
    private function sendAdminNotification($franchise)
    {
        try {
            $adminEmail = config('app.admin_email', 'admin@example.com');
            
            Mail::send('emails.franchise-admin-notification', [
                'franchise' => $franchise
            ], function ($message) use ($adminEmail, $franchise) {
                $message->to($adminEmail)
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('New Franchise Application from ' . $franchise->full_name);
            });

            Log::info('Admin notification sent to: ' . $adminEmail);
            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send admin notification: ' . $e->getMessage());
            return false;
        }
    }
    
    // REMOVED: sendUserConfirmation() method completely
}