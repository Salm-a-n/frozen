<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class dashboardController extends Controller
{
    public function index(){

        $totalRewardTypes = DB::table('reward_type')->count();
        $contactInfo = DB::table('contact_infos')->count();
        $totalReward= DB::table('rewards')->count();
        $members= DB::table('members')->count();
        $franchise= DB::table('franchises')->count();
        $claimedRewards = DB::table('user_rewards')
    ->whereNotNull('claimed_at')
    ->count(); 

$updatedRewards = DB::table('user_rewards')
    ->whereNotNull('claimed_update_at')
    ->count();

    $totalRewardCodes = DB::table('reward_codes')->count();

$claimedCodes = DB::table('reward_codes')
    ->where('is_verified', 1)
    ->count();
    

        return view('layouts.admindashboard',compact('totalRewardTypes','totalReward','members','franchise',
        'claimedRewards','updatedRewards','totalRewardCodes','claimedCodes','contactInfo'));
    }
}
