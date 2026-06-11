<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\RewardCodeController;
use App\Http\Controllers\AutheticateController;
use App\Http\Controllers\Api\HomeBlogApiController;
use App\Http\Controllers\Api\ContactApiController;
use App\Http\Controllers\Api\FranchiseApiController;
use App\Http\Controllers\Api\EmailApiController;

// ============ EXISTING ROUTES (Keep these) ============
Route::get('/server_time', [RewardCodeController::class,'serverTime']);
Route::post('reward-scretkey', [RewardController::class,'claimReward']);
Route::post('/verify-code', [RewardCodeController::class, 'verifyCode']);
Route::post('/register-member', [AutheticateController::class, 'register_member']);
Route::post('/login-member', [AutheticateController::class, 'loginMember']);
Route::get('/random-reward', [RewardCodeController::class, 'getRandomReward']);
Route::post('/button-claim-reward', [RewardCodeController::class, 'buttonOnclickclaimReward']);

// ✅ THIS IS THE CRITICAL ROUTE - MUST EXIST!
Route::post('/get-reward-by-user', [RewardCodeController::class, 'getUserRewardsofetch']);

// Other home/blog routes
Route::get('/home-blogs',[HomeBlogApiController::class,'index']);
Route::get('/blog/{id}',[HomeBlogApiController::class,'getFullBlog']);

// Game session
Route::post('/game_session', [AutheticateController::class, 'GameSession']);

// Contact Us
Route::post('submit-contact',[ContactApiController::class,'store']);
Route::post('contact-footer', [ContactApiController::class, 'storeContact']);

// ============ OPTIONAL: Real-time checking (can add later) ============
Route::get('/check-reward-status/{userId}', [RewardCodeController::class, 'checkRewardStatus']);
Route::get('/get-user-rewards-enhanced/{userId}', [RewardCodeController::class, 'getUserRewardsEnhanced']);
Route::get('/reward-details/{rewardId}', [RewardCodeController::class, 'getRewardDetails']);

// User game reward
Route::post('/get-user-game-reward', [RewardCodeController::class, 'getUserGameReward']);

// Franchise
Route::post('submit-franchise',[FranchiseApiController::class,'store']);

// Check user reward
Route::post('/check-user-reward', [RewardCodeController::class, 'checkUserReward']);

// Game progress
Route::post('/save-game-progress', [AutheticateController::class, 'saveProgress']);
Route::get('/get-progress/{id}', [AutheticateController::class, 'getProgress']);
Route::get('/game-status/{userId}', [AutheticateController::class, 'gameStatus']);
Route::post('/claim_win_reward', [AutheticateController::class, 'claimWinReward']);

?>