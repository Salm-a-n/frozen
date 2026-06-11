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
use Illuminate\Support\Facades\DB;

class RewardCodeController extends Controller
{
    public function serverTime()
    {
        return response()->json([
            'timestamp' => now()->timestamp,
            'datetime' => now()->toDateTimeString()
        ]);
    }

    public function verifyCode(Request $request)
    {
        $code = strtoupper(trim($request->input('code')));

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

   public function getRandomReward(Request $request)
{
    $userId = $request->login_id;

    if (!$userId) {
        return response()->json([
            'status' => false,
            'message' => 'Login ID missing'
        ]);
    }

    // Check if user already has an unclaimed real reward (reward_type_id = 1)
    $existingUnclaimed = UserReward::where('user_id', $userId)
        ->where('claimed_status', 0)
        ->where('reward_type_id', 1)
        ->first();

    if ($existingUnclaimed) {
        return response()->json([
            'status' => true,
            'reward' => [
                'id' => $existingUnclaimed->id,
                'type' => $existingUnclaimed->rewardType->type ?? 'Reward',
                'message' => $existingUnclaimed->reward->message,
                'type_id' => 1,
            ]
        ]);
    }

    // Count REAL rewards (type_id = 1) in last 24 hours
    $twentyFourHoursAgo = now()->subHours(24);
    
    $realRewardsCount = UserReward::where('user_id', $userId)
        ->where('reward_type_id', 1)
        ->where('created_at', '>=', $twentyFourHoursAgo)
        ->count();
    
    // If user already won 4 real rewards in last 24 hours, give Fun Win (type_id = 2) instantly
    if ($realRewardsCount >= 4) {
        $funWin = UserReward::create([
            'user_id' => $userId,
            'reward_id' => null,
            'reward_type_id' => 2,
            'claimed_status' => 1,
            'admin_status' => 'pending',
            'claimed_at' => now(),
            'expires_at' => now()->addHours(24),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json([
            'status' => true,
            'reward' => [
                'id' => $funWin->id,
                'type' => 'Fun Win',
                'message' => 'You\'re awesome! Try again tomorrow!',
                'type_id' => 2,
                'claimed_at' => $funWin->claimed_at
            ]
        ]);
    }

    // ✅ NEW: Select reward type based on priority/probability from reward_type table
    $selectedRewardType = $this->selectRewardTypeByPriority();
    
    if (!$selectedRewardType) {
        // Fallback to Fun Win if no reward types configured
        $funWin = UserReward::create([
            'user_id' => $userId,
            'reward_id' => null,
            'reward_type_id' => 2,
            'claimed_status' => 1,
            'admin_status' => 'pending',
            'claimed_at' => now(),
            'expires_at' => now()->addHours(24),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json([
            'status' => true,
            'reward' => [
                'id' => $funWin->id,
                'type' => 'Fun Win',
                'message' => 'You\'re awesome! Try again tomorrow!',
                'type_id' => 2,
                'claimed_at' => $funWin->claimed_at
            ]
        ]);
    }

    // Get a random reward from the selected reward type
    try {
        $reward = Reward::where('reward_type_id', $selectedRewardType->id)
            ->whereNull('deleted_at')
            ->inRandomOrder()
            ->first();
    } catch (\Exception $e) {
        \Log::error('Error fetching reward: ' . $e->getMessage());
        $reward = null;
    }

    // If no reward available for this type, give Fun Win
    if (!$reward) {
        $funWin = UserReward::create([
            'user_id' => $userId,
            'reward_id' => null,
            'reward_type_id' => 2,
            'claimed_status' => 1,
            'admin_status' => 'pending',
            'claimed_at' => now(),
            'expires_at' => now()->addHours(24),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json([
            'status' => true,
            'reward' => [
                'id' => $funWin->id,
                'type' => 'Fun Win',
                'message' => 'You\'re awesome! Try again tomorrow!',
                'type_id' => 2,
                'claimed_at' => $funWin->claimed_at
            ]
        ]);
    }

    // Determine if this is a real reward (type_id = 1) or other type
    $isRealReward = ($selectedRewardType->id == 1);
    
    // Create new user reward
    $userReward = UserReward::create([
        'user_id' => $userId,
        'reward_id' => $reward->id,
        'reward_type_id' => $selectedRewardType->id,
        'claimed_status' => $isRealReward ? 0 : 1, // Auto-claim non-real rewards
        'admin_status' => 'pending',
        'claimed_at' => $isRealReward ? null : now(),
        'expires_at' => $isRealReward ? null : now()->addHours(24),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $responseData = [
        'status' => true,
        'reward' => [
            'id' => $userReward->id,
            'type' => $reward->rewardType->type ?? 'Reward',
            'message' => $reward->message,
            'type_id' => $selectedRewardType->id,
        ]
    ];

    // Add claimed_at for auto-claimed rewards
    if (!$isRealReward) {
        $responseData['reward']['claimed_at'] = $userReward->claimed_at;
    }

    return response()->json($responseData);
}

/**
 * Select a reward type based on priority/probability from reward_type table
 */
private function selectRewardTypeByPriority()
{
    // Get all reward types that have probability > 0
    $rewardTypes = RewardType::where('probability', '>', 0)
        ->orderBy('probability', 'desc')
        ->get();
    
    if ($rewardTypes->isEmpty()) {
        return null;
    }
    
    // Calculate total probability sum
    $totalProbability = $rewardTypes->sum('probability');
    
    // Select random number between 1 and total probability
    $randomValue = mt_rand(1, $totalProbability);
    $cumulativeProbability = 0;
    
    foreach ($rewardTypes as $type) {
        $cumulativeProbability += $type->probability;
        if ($randomValue <= $cumulativeProbability) {
            return $type;
        }
    }
    
    // Fallback to first type if something goes wrong
    return $rewardTypes->first();
}
    public function buttonOnclickclaimReward(Request $request)
    {
        $userId = $request->login_id;
        
        $userReward = UserReward::where('user_id', $userId)
            ->where('claimed_status', 0)
            ->where('reward_type_id', 1)
            ->first();

        if (!$userReward) {
            return response()->json([
                'success' => false,
                'message' => 'No reward found to claim.'
            ]);
        }
        
        $now = now();
        
        $userReward->update([
            'claimed_status' => 1,
            'claimed_at' => $now,
            'expires_at' => $now->copy()->addHours(24),  // ✅ Changed to 24 hours
            'updated_at' => $now,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reward claimed successfully!',
            'reward' => [
                'id' => $userReward->id,
                'message' => $userReward->reward->message,
                'claimed_at' => $userReward->claimed_at,
                'expires_at' => $userReward->expires_at,
            ]
        ]);
    }

    public function getUserRewardsofetch(Request $request)
    {
        $userId = $request->login_id;
        
        // ========== ACTIVE REWARD ==========
        $activeReward = UserReward::where('user_id', $userId)
            ->where('claimed_status', 1)
            ->where('reward_type_id', 1)
            ->where('admin_status', 'pending')
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->with(['rewardType', 'reward'])
            ->orderBy('claimed_at', 'desc')
            ->first();
        
        // ========== HISTORY REWARDS ==========
        $historyRewards = UserReward::where('user_id', $userId)
            ->where(function($q) {
                $q->where('reward_type_id', 2)
                  ->orWhere('admin_status', 'claimed')
                  ->orWhere(function($sub) {
                      $sub->where('reward_type_id', 1)
                          ->where('claimed_status', 1)
                          ->where('expires_at', '<=', now());
                  });
            })
            ->with(['rewardType', 'reward'])
            ->orderBy('claimed_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'latest' => $activeReward,
            'rewards' => $historyRewards,
            'server_time' => now()->toDateTimeString(),
        ]);
    }

    public function checkUserReward(Request $request)
    {
        return $this->getUserRewardsofetch($request);
    }

    public function getUserGameReward(Request $request)
    {
        $userId = $request->login_id;
        $latestReward = UserGameReward::where('user_id', $userId)
            ->orderBy('reward_claimed_at', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        $latestRewardId = optional($latestReward)->id;

        $oldLatestReward = UserGameReward::where('user_id', $userId)
            ->where('id', '!=', $latestRewardId)
            ->orderBy('reward_claimed_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $allRewards = UserGameReward::where('user_id', $userId)
            ->orderBy('reward_claimed_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'latest' => $latestReward,
            'old_latest' => $oldLatestReward,
            'rewards' => $allRewards
        ]);
    }

    public function getUserRewardsEnhanced(Request $request, $userId)
    {
        try {
            $rewards = DB::table('user_rewards')
                ->leftJoin('users', 'user_rewards.user_id', '=', 'users.id')
                ->leftJoin('rewards', 'user_rewards.reward_id', '=', 'rewards.id')
                ->leftJoin('reward_type', 'user_rewards.reward_type_id', '=', 'reward_type.id')
                ->select(
                    'user_rewards.id',
                    'user_rewards.user_id',
                    'user_rewards.admin_status',
                    'user_rewards.claimed_at',
                    'user_rewards.expires_at',
                    'user_rewards.extended_hours',
                    'user_rewards.last_extended_at',
                    'rewards.message',
                    'reward_type.type',
                    'users.name',
                    'users.email'
                )
                ->where('user_rewards.user_id', $userId)
                ->get();
 
            if ($rewards->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No rewards found'
                ], 404);
            }
 
            $processed = [];
 
            foreach ($rewards as $reward) {
                $claimedDate = $reward->claimed_at ? Carbon::parse($reward->claimed_at) : null;
                $expiryDate = $reward->expires_at 
                    ? Carbon::parse($reward->expires_at)
                    : ($claimedDate ? $claimedDate->copy()->addHours(24) : null);  // ✅ Changed to 24 hours
 
                $isExpired = $expiryDate ? $expiryDate->isPast() : false;
                $isClaimed = $reward->admin_status === 'claimed';
 
                if (!$isClaimed) {
                    $status = 'pending';
                } elseif ($isExpired) {
                    $status = 'expired';
                } else {
                    $status = 'active';
                }
 
                $processed[] = [
                    'id' => $reward->id,
                    'type' => $reward->type,
                    'message' => $reward->message,
                    'claimed_at' => $claimedDate ? $claimedDate->toDateTimeString() : null,
                    'expires_at' => $expiryDate ? $expiryDate->toDateTimeString() : null,
                    'status' => $status,
                    'is_expired' => $isExpired,
                    'is_claimed' => $isClaimed,
                    'extended_hours' => $reward->extended_hours ?? 0,
                    'last_extended_at' => $reward->last_extended_at,
                ];
            }
 
            $data = [
                'active' => array_filter($processed, fn($r) => $r['status'] === 'active'),
                'expired' => array_filter($processed, fn($r) => $r['status'] === 'expired'),
                'pending' => array_filter($processed, fn($r) => $r['status'] === 'pending'),
                'all' => $processed
            ];
 
            return response()->json([
                'success' => true,
                'user_id' => $userId,
                'data' => $data
            ]);
 
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function checkRewardStatus(Request $request, $userId)
    {
        try {
            $rewards = DB::table('user_rewards')
                ->where('user_rewards.user_id', $userId)
                ->get();
 
            if ($rewards->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'status_counts' => [
                        'active' => 0,
                        'expired' => 0,
                        'pending' => 0
                    ]
                ]);
            }
 
            $counts = ['active' => 0, 'expired' => 0, 'pending' => 0];
 
            foreach ($rewards as $reward) {
                $claimedDate = $reward->claimed_at ? Carbon::parse($reward->claimed_at) : null;
                $expiryDate = $reward->expires_at 
                    ? Carbon::parse($reward->expires_at)
                    : ($claimedDate ? $claimedDate->copy()->addHours(24) : null);  // ✅ Changed to 24 hours
 
                $isExpired = $expiryDate ? $expiryDate->isPast() : false;
                $isClaimed = $reward->admin_status === 'claimed';
 
                if (!$isClaimed) {
                    $counts['pending']++;
                } elseif ($isExpired) {
                    $counts['expired']++;
                } else {
                    $counts['active']++;
                }
            }
 
            return response()->json([
                'success' => true,
                'user_id' => $userId,
                'status_counts' => $counts,
                'total' => count($rewards)
            ]);
 
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getRewardDetails(Request $request, $rewardId)
    {
        try {
            $reward = DB::table('user_rewards')
                ->leftJoin('rewards', 'user_rewards.reward_id', '=', 'rewards.id')
                ->leftJoin('reward_type', 'user_rewards.reward_type_id', '=', 'reward_type.id')
                ->select(
                    'user_rewards.*',
                    'rewards.message',
                    'reward_type.type'
                )
                ->where('user_rewards.id', $rewardId)
                ->first();
 
            if (!$reward) {
                return response()->json([
                    'success' => false,
                    'message' => 'Reward not found'
                ], 404);
            }
 
            $claimedDate = $reward->claimed_at ? Carbon::parse($reward->claimed_at) : null;
            $expiryDate = $reward->expires_at 
                ? Carbon::parse($reward->expires_at)
                : ($claimedDate ? $claimedDate->copy()->addHours(24) : null);  // ✅ Changed to 24 hours
 
            $isExpired = $expiryDate ? $expiryDate->isPast() : false;
            $isClaimed = $reward->admin_status === 'claimed';
 
            return response()->json([
                'success' => true,
                'reward' => [
                    'id' => $reward->id,
                    'type' => $reward->type,
                    'message' => $reward->message,
                    'claimed_at' => $claimedDate ? $claimedDate->toDateTimeString() : null,
                    'expires_at' => $expiryDate ? $expiryDate->toDateTimeString() : null,
                    'status' => $isClaimed ? ($isExpired ? 'expired' : 'active') : 'pending',
                    'is_claimed' => $isClaimed,
                    'is_expired' => $isExpired,
                    'extended_hours' => $reward->extended_hours ?? 0,
                    'last_extended_at' => $reward->last_extended_at,
                ]
            ]);
 
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}