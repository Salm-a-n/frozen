<?php

namespace App\Http\Controllers;

use App\Exports\MonthlyReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MemberController extends Controller
{
    public function viewMembers(Request $request)
    {
        $search = $request->input('search');
        $month  = $request->input('month');

        $query = DB::table('user_rewards')
            ->leftJoin('users', 'user_rewards.user_id', '=', 'users.id')
            ->leftJoin('rewards', 'user_rewards.reward_id', '=', 'rewards.id')
            ->leftJoin('reward_type', 'user_rewards.reward_type_id', '=', 'reward_type.id')
            ->select(
                'users.name as username',
                'users.email',
                'users.phone',
                'rewards.message',
                'reward_type.type',
                'user_rewards.claimed_at',
                'user_rewards.claimed_update_at',
                'user_rewards.admin_status',
                'user_rewards.expires_at',
                'user_rewards.extended_hours',
                'user_rewards.last_extended_at',
                'user_rewards.id',
                'user_rewards.claimed_status'
            );

        if (!empty($month)) {
            $query->whereMonth('user_rewards.claimed_at', $month);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'LIKE', "%$search%")
                  ->orWhere('users.email', 'LIKE', "%$search%")
                  ->orWhere('users.phone', 'LIKE', "%$search%")
                  ->orWhere('reward_type.type', 'LIKE', "%$search%");
            });
        }

        $members = $query->orderBy('user_rewards.created_at', 'desc')->paginate(10);

        return view('members.view-members', compact('members', 'search','month'));
    }

    public function viewSingleMembers($id)
    {
        $singleMember = DB::table('user_rewards')
            ->leftJoin('users', 'user_rewards.user_id', '=', 'users.id')
            ->leftJoin('rewards', 'user_rewards.reward_id', '=', 'rewards.id')
            ->leftJoin('reward_type', 'user_rewards.reward_type_id', '=', 'reward_type.id')
            ->select(
                'users.id as user_id',
                'users.name as username',
                'users.email',
                'users.phone',
                'rewards.message',
                'reward_type.type',
                'user_rewards.claimed_at',
                'user_rewards.claimed_update_at',
                'user_rewards.admin_status',
                'user_rewards.expires_at',
                'user_rewards.extended_hours',
                'user_rewards.last_extended_at',
                'user_rewards.id',
                'user_rewards.claimed_status'
            )
            ->where('user_rewards.id', $id)
            ->first();

        return view('members.single-member', compact('singleMember'));
    }

    public function UpdateClaimdate(Request $request, $id)
    {
        DB::table('user_rewards')
            ->where('id', $id)
            ->update([
                'claimed_update_at' => $request->claimed_update_at
            ]);

        return redirect('view-members')->with('Success', 'Updated successfully!');
    }

    /**
     * Update reward status (pending/claimed) and extend time
     */
    public function updateRewardStatusAndTime(Request $request, $id)
    {
        $request->validate([
            'admin_status' => 'required|in:pending,claimed',
            'extend_hours' => 'nullable|integer|min:1|max:168',
        ]);

        $userReward = DB::table('user_rewards')->where('id', $id)->first();

        if (!$userReward) {
            return response()->json(['error' => 'Reward not found'], 404);
        }

        $updateData = [
            'admin_status' => $request->admin_status,
            'claimed_update_at' => Carbon::now(),
        ];

        // If extending time
        if ($request->extend_hours && $request->extend_hours > 0) {
            // Get current expiry (use expires_at if exists, otherwise calculate from claimed_at)
            if ($userReward->expires_at) {
                $currentExpiry = Carbon::parse($userReward->expires_at);
            } else if ($userReward->claimed_at) {
                $currentExpiry = Carbon::parse($userReward->claimed_at)->addHours(14);
            } else {
                $currentExpiry = Carbon::now();
            }

            // Only extend if not expired OR admin wants to extend anyway
            $newExpiry = $currentExpiry->copy()->addHours($request->extend_hours);
            $currentExtended = $userReward->extended_hours ?? 0;

            $updateData['expires_at'] = $newExpiry;
            $updateData['extended_hours'] = $currentExtended + $request->extend_hours;
            $updateData['last_extended_at'] = Carbon::now();
        }

        DB::table('user_rewards')->where('id', $id)->update($updateData);

        // Get updated record
        $updatedReward = DB::table('user_rewards')->where('id', $id)->first();

        return response()->json([
            'success' => true,
            'message' => 'Reward updated successfully',
            'data' => $updatedReward,
            'new_expiry' => $updatedReward->expires_at ?? null
        ]);
    }

    public function DeleteClaimedReward($id)
    {
        $row = DB::table('user_rewards')->find($id);
        DB::table('user_rewards')->where('id', $id)->delete();
        return redirect('view-members')->with('Success', 'Claimed Reward deleted.');
    }

    public function downloadMonthlyReport(Request $request)
    {
        $month = $request->month;

        if (!$month) {
            return back()->with('error', 'Please select a month to download');
        }

        $fileName = 'monthly_report_' . $month . '.xlsx';

        return Excel::download(new MonthlyReportExport($month), $fileName);
    }
}