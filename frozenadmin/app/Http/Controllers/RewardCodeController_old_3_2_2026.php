<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\RewardCode;
use App\Models\RewardType;
use App\Models\Reward;
use App\Models\UserReward;
use App\Models\UserGameReward;



class RewardCodeController extends Controller
{
public function serverTime()
    {
        return response()->json([
            // 'server_time' => Carbon::now()->toIso8601String(),
            // 'timezone' => config('app.timezone'),
            // 'timestamp' => Carbon::now()->timestamp
            'now' => now(),
             'server_time' => now()->format('Y-m-d H:i:s'), // plain datetime, same as claimed_at
        'timestamp' => now()->timestamp,
        ]);
    }
public function verifyCode(Request $request)
{
    $code = strtoupper(trim($request->input('code')));
    // \Log::info('Verifying code:', ['code' => $code]);

    if (strlen($code) !== 6) {
        return response()->json([
            'success' => false,
            'message' => 'Code must be 6 characters long'
        ], 400);
    }

    $reward = RewardCode::where('code', $code)->first();

    if (!$reward) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid or non-existent code'
        ], 404);
    }
    if ($reward->is_claimed) {
        return response()->json([
            'success' => false,
            'message' => 'This code has already been claimed'
        ], 400);
    }

    if (!empty($reward->is_verified) && $reward->is_verified == true) {
        return response()->json([
            'success' => false,
            'message' => 'This code has already been verified.'
        ], 400);
    }

    $reward->is_verified = true;
    $reward->claim_token = Str::random(40);
    $reward->token_expires_at = now()->addHours(24);
    $reward->save();

    return response()->json([
        'success' => true,
        'message' => 'Code verified successfully',
        'claim_token' => $reward->claim_token,
        'expires_at' => $reward->token_expires_at,
    ]);
}
// public function getRandomReward()
// {
//     $rewards = RewardType::with('rewards')->get();

//     if ($rewards->isEmpty()) {
//         return response()->json(['status' => false, 'message' => 'No rewards found']);
//     }

//     if ($rewards->sum('probability') == 0) {
//         return response()->json(['status' => false, 'message' => 'No reward probability set']);
//     }

//     // Weighted random logic
//     $totalWeight = $rewards->sum('probability');
//     $random = rand(1, $totalWeight);
//     $current = 0;

//     foreach ($rewards as $type) {
//         $current += $type->probability;

//         if ($random <= $current) {
//             // pick a random reward message from that type
//             $reward = $type->rewards()->inRandomOrder()->first();

//             return response()->json([
//                 'status' => true,
//                 'reward' => [
//                     'type' => $type->type,
//                     'message' => $reward->message
//                 ]
//             ]);
//         }
//     }
// }

// public function getRandomReward(Request $request)
// {
//     $userId = $request->login_id;
//     $existingReward = UserReward::where('user_id', $userId)
//                                 ->where('claimed_status', 0)
//                                 ->with(['reward', 'rewardType'])
//                                 ->first();

//     if ($existingReward) {
//         return response()->json([
//             'status' => true,
//             'reward' => [
//                 'type' => $existingReward->rewardType->type,
//                 'message' => $existingReward->reward->message
//             ]
//         ]);
//     }

//     $rewardTypes = RewardType::all();
//     $totalWeight = $rewardTypes->sum('probability');
//     $random = rand(1, $totalWeight);
//     $current = 0;

//     foreach ($rewardTypes as $type) {
//         $current += $type->probability;
//         if ($random <= $current) {
//             $selectedType = $type;
//             break;
//         }
//     }

    
//     $reward = Reward::where('reward_type_id', $selectedType->id)->inRandomOrder()->first();

   
//     $userReward = UserReward::create([
//         'user_id' => $userId,
//         'reward_id' => $reward->id,
//         'reward_type_id' => $selectedType->id,
//     ]);

//     return response()->json([
//         'status' => true,
//         'reward' => [
//             'type' => $selectedType->type,
//             'message' => $reward->message
//         ]
//     ]);
// }
// public function getRandomReward(Request $request)
// {
//     $userId = $request->login_id;

//     if (!$userId) {
//         return response()->json([
//             'status' => false,
//             'message' => 'Login ID missing'
//         ]);
//     }

//     // STEP 1: Check if user already has an unclaimed reward
//     $existingReward = UserReward::where('user_id', $userId)
//         ->where('claimed_status', 0)
//         ->with(['reward', 'rewardType'])
//         ->first();

//     if ($existingReward) {
//         // Return existing reward (do NOT generate new one)
//         return response()->json([
//             'status' => true,
//             'reward' => [
//                 'type' => $existingReward->rewardType->type,
//                 'message' => $existingReward->reward->message
//             ]
//         ]);
//     }

//     // STEP 2: Generate a new reward (only if no existing reward)
//     $rewardTypes = RewardType::all();

//     if ($rewardTypes->isEmpty()) {
//         return response()->json([
//             'status' => false,
//             'message' => 'No reward types found'
//         ]);
//     }

//     $totalWeight = $rewardTypes->sum('probability');
//     $random = rand(1, $totalWeight);
//     $current = 0;

//     foreach ($rewardTypes as $type) {
//         $current += $type->probability;
//         if ($random <= $current) {
//             $selectedType = $type;
//             break;
//         }
//     }

//     // Select reward inside the selected type
//     $reward = Reward::where('reward_type_id', $selectedType->id)
//         ->inRandomOrder()
//         ->first();

//     if (!$reward) {
//         return response()->json([
//             'status' => false,
//             'message' => 'No rewards found for selected type'
//         ]);
//     }

//     // STEP 3: Save to user_rewards table
//     UserReward::create([
//         'user_id' => $userId,
//         'reward_id' => $reward->id,
//         'reward_type_id' => $selectedType->id,
//         'claimed_status' => 0, // Ensure default
//     ]);

//     // Return newly generated reward
//     return response()->json([
//         'status' => true,
//         'reward' => [
//             'type' => $selectedType->type,
//             'message' => $reward->message
//         ]
//     ]);
// }
public function getRandomReward(Request $request)
{
    $userId = $request->login_id;

    if (!$userId) {
        return response()->json([
            'status' => false,
            'message' => 'Login ID missing'
        ]);
    }

    /* -------------------------
       STEP 1: Detect current cycle
    --------------------------*/
    $lastReward = UserReward::where('user_id', $userId)
        ->orderByDesc('cycle_id')
        ->orderByDesc('created_at')
        ->first();

    $currentCycleId = 1;

    if ($lastReward) {
        $cycleStartTime = UserReward::where('user_id', $userId)
            ->where('cycle_id', $lastReward->cycle_id)
            ->min('created_at');

        if ($cycleStartTime && now()->diffInHours($cycleStartTime, true) < 24) {
            $currentCycleId = $lastReward->cycle_id;
        } else {
            $currentCycleId = $lastReward->cycle_id + 1;
        }
    }

    /* -------------------------
       STEP 2: Check cycle limit (4 rewards)
    --------------------------*/
    $claimedRewardIds = UserReward::where('user_id', $userId)
        ->where('cycle_id', $currentCycleId)
        ->pluck('reward_id')
        ->toArray();

    if (count($claimedRewardIds) >= 4) {
        return response()->json([
            'status' => true,
            'reward' => [
                'type' => 'Fun Win',
                'message' => 'You’re awesome! Try again tomorrow!',
                'type_id' => 2
            ]
        ]);
    }

    /* -------------------------
       STEP 3: Pick a NEW reward (no repeats)
    --------------------------*/
    $reward = Reward::whereNotIn('id', $claimedRewardIds)
        ->inRandomOrder()
        ->first();

    if (!$reward) {
        // Safety fallback (should never happen)
        return response()->json([
            'status' => true,
            'reward' => [
                'type' => 'Fun Win',
                'message' => 'You’re awesome! Try again tomorrow!',
                'type_id' => 2
            ]
        ]);
    }

    /* -------------------------
       STEP 4: Save reward
    --------------------------*/
    UserReward::create([
        'user_id'         => $userId,
        'reward_id'       => $reward->id,
        'reward_type_id'  => $reward->reward_type_id,
        'claimed_status'  => ($reward->reward_type_id == 1) ? 0 : 1,
        'cycle_id'        => $currentCycleId,
        'created_at'      => now(),
        'updated_at'      => now(),
    ]);

    /* -------------------------
       STEP 5: Return reward
    --------------------------*/
    return response()->json([
        'status' => true,
        'reward' => [
            'id'        => $reward->id,
            'type'      => $reward->rewardType->type ?? 'Reward',
            'message'   => $reward->message,
            'type_id'   => $reward->reward_type_id,
            'created_at' => now()->format('Y-m-d H:i:s')
        ]
    ]);
}


public function buttonOnclickclaimReward(Request $request)
{
    $userId = $request->login_id;
    $userReward = UserReward::where('user_id', $userId)
        ->where('claimed_status', 0)
        ->first();

    if (!$userReward) {
        return response()->json([
            'success' => false,
            'message' => 'No reward found to claim.'
        ]);
    }
    $userReward->update([
        'claimed_status' => 1,
        'claimed_at' => now()->format('Y-m-d H:i:s'),
        'created_at'=>now()->format('Y-m-d H:i:s'),
        'updated_at'=>now()->format('Y-m-d H:i:s'),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Reward claimed successfully!',
        'reward_code' => $userReward,
        'claimed_status' => $userReward->claimed_status
    ]);
}

public function getUserRewardsofetch(Request $request)
{
    $userId = $request->login_id;
    $latestReward = UserReward::where('user_id', $userId)
    ->where('claimed_status', 1) 
    ->orderBy('claimed_at', 'desc')
    ->with(['rewardType', 'reward'])
    ->first();
    
   $now = now();

$pendingReward = UserReward::where('user_id', $userId)
    ->where('claimed_status', 0)
    ->where('reward_type_id', 1)
    ->where('created_at', '>=', $now->copy()->subHours(24))
    ->with(['rewardType', 'reward'])
    ->orderBy('created_at', 'desc')
    ->get();
    
//     return response()->json([
//     'server_time' => now()->toDateTimeString(),
//     'cutoff_time' => now()->subHours(24)->toDateTimeString(),
//     'pending_rewards' => $pendingReward->map(function ($r) {
//         return [
//             'id' => $r->id,
//             'created_at' => $r->created_at->toDateTimeString(),
//             'is_expired' => $r->created_at->lt(now()->subHours(24)),
//         ];
//     }),
// ]);


$hasClaimedLatest = $latestReward ? $latestReward->claimed_status === 1 : false;

    //   $oldLatestReward = UserReward::where('user_id', $userId)
    //     ->where('claimed_status', 1)
    //     ->where('reward_type_id', 1)
    //     ->orderBy('claimed_at', 'desc')
    //     ->skip(1)   // SKIP the latest
    //     ->take(1)   // Take the second latest
    //     ->with(['rewardType', 'reward'])
    //     ->get();

    
    
$latestRewardId = optional($latestReward)->id;

$oldLatestReward = UserReward::where('user_id', $userId)
    ->where(function ($query) use ($latestRewardId) {

        // Case 1: already claimed (excluding latest)
        $query->where(function ($q) use ($latestRewardId) {
            $q->where('claimed_status', 1)
              ->where('reward_type_id', 1);

            if ($latestRewardId) {
                $q->where('id', '!=', $latestRewardId);
            }
        });

        // Case 2: unclaimed but expired (older than 24h)
        $query->orWhere(function ($q) {
            $q->where('claimed_status', 0)
              ->where('created_at', '<=', Carbon::now()->subHours(24));
        });

    })
    ->with(['rewardType', 'reward'])
    ->orderBy('created_at', 'desc')
    ->get();




//print_r($oldLatestReward);die(); 
    $allRewards = UserReward::where('user_id', $userId)
        ->orderBy('claimed_at', 'desc')
        ->with(['rewardType', 'reward'])
        ->get();

    return response()->json([
       'success' => true,
    'latest' => $latestReward ,
    'has_claimed_latest' => $hasClaimedLatest,
    'old_latest' => $oldLatestReward,
    'pending' => $pendingReward,
    'rewards' => $allRewards
    ]); 
}
public function getUserGameReward(Request $request)
{
    $userId = $request->login_id;
    $latestReward = UserGameReward::where('user_id', $userId)
    ->orderBy('reward_claimed_at', 'desc')
    ->orderBy('id', 'desc')
    ->first();

// $hasClaimedLatest = $latestReward ? $latestReward->claimed_status === 1 : false;

   $latestRewardId = optional($latestReward)->id;

$oldLatestReward = UserGameReward::where('user_id', $userId)
    ->where('id','!=',$latestRewardId)
    ->orderBy('reward_claimed_at', 'desc')
    ->orderBy('id', 'desc')
    ->get();    // get ALL remaining records

    $allRewards = UserGameReward::where('user_id', $userId)
        ->orderBy('reward_claimed_at', 'desc')
        ->orderBy('id', 'desc')
        ->get();

    return response()->json([
       'success' => true,
    'latest' => $latestReward,
  //  'has_claimed_latest' => $hasClaimedLatest,
    'old_latest' => $oldLatestReward,
    'rewards' => $allRewards
    ]); 
}

}
