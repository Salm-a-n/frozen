<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RewardController extends Controller
{

    public function claimReward(Request $request)
    {
        $code = trim($request->input('code'));

        DB::beginTransaction();

        try {
            
            $rewardCode = DB::table('reward_codes')
                ->where('code', $code)
                ->lockForUpdate()
                ->first();

            // If code not found
            if (!$rewardCode) {
                DB::rollBack();
                return response()->json([
                    'status' => 'invalid',
                    'message' => 'Invalid code. Please check and try again.'
                ]);
            }

            // If already claimed
            if ($rewardCode->is_claimed) {
                DB::rollBack();
                return response()->json([
                    'status' => 'duplicate',
                    'message' => 'Better luck next time — this code has already been claimed.'
                ]);
            }

            // ✅ Step 2: Randomly select a reward
            $reward = $this->getRandomReward();

            // ✅ Step 3: Mark as claimed
            DB::table('reward_codes')
                ->where('id', $rewardCode->id)
                ->update([
                    'is_claimed' => true,
                    'claimed_at' => now(),
                    'reward_id' => $reward->id,
                    'updated_at' => now(),
                ]);

            DB::commit();

            // ✅ Step 4: Show success message
            return response()->json([
                'status' => 'success',
                'message' => "🎉 Congratulations! You won: {$reward->name} ({$reward->type})",
                'reward' => $reward
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong while claiming your reward.',
                'error' => $e->getMessage()
            ]);
        }
    }

   private function getRandomReward()
{
    $rewards = DB::table('rewards')->get(); 
    foreach ($rewards as $reward) {
        $reward->chance = ($reward->type === 'Rare Big Win') ? 0.1 : 0.9;
    }
    $random = mt_rand() / mt_getrandmax();
    $cumulative = 0;
    foreach ($rewards as $reward) {
        $cumulative += $reward->chance;
        if ($random <= $cumulative) {
            return $reward;
        }
    }

    return $rewards->first();
}


}


