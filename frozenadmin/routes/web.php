<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrController;
use App\Http\Controllers\AutheticateController;
use App\Http\Controllers\RewardtypeController;
use App\Http\Controllers\RewardmessageController;
use App\Http\Controllers\HomeblogController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactinfoController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\FranchiseController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\FootercontactController;
use App\Http\Middleware\CheckUserRole;

Route::get('/', [AutheticateController::class, 'signin']);
Route::get('/sign-up-the-admin-pannel', [AutheticateController::class, 'view']);
Route::post('/register', [AutheticateController::class, 'register']);
Route::post('/login', [AutheticateController::class, 'login']);
Route::post('/logout', [AutheticateController::class, 'logout']);

// Middleware CheckUserRole -1
Route::middleware([CheckUserRole::class . ':1'])->group(function () {
    Route::get('/admin-dashboard', [QrController::class, 'admindashboard']);
    Route::get('/viewCreatepage', [QrController::class, 'ViewIndexpage']);
    Route::get('/create-qrcode', [QrController::class, 'viewCreatepage'])->name('qrcode.create');
    Route::post('/storeurl', [QrController::class, 'storeUrl']);

    // Reward-Type
    Route::get('/viewreward-type', [RewardtypeController::class, 'viewType']);
    Route::get('/addreward-type', [RewardtypeController::class, 'addType']);
    Route::post('/postreward-type', [RewardtypeController::class, 'postType']);
    Route::get('/editreward-type/{id}', [RewardtypeController::class, 'editType']);
    Route::post('/updatereward-type/{id}', [RewardtypeController::class, 'updateType']);
    Route::delete('/deletereward-type/{id}', [RewardtypeController::class, 'deleteType']);

    // Reward Message
    Route::get('/viewreward-message', [RewardmessageController::class, 'viewMessage']);
    Route::get('/addreward-message', [RewardmessageController::class, 'addMessage']);
    Route::post('/postreward-message', [RewardmessageController::class, 'postMessage']);
    Route::get('viewreward-message/{id}', [RewardmessageController::class, 'singleView']);
    Route::get('/editreward-message/{id}', [RewardmessageController::class, 'EditMessage']);
    Route::post('/updatereward-message/{id}', [RewardmessageController::class, 'UpdateMessage']);
    Route::delete('/deletereward-message/{id}', [RewardmessageController::class, 'deleteMessage']);
    Route::get('/restorereward-message/{id}', [RewardmessageController::class, 'restoreMessage']);

    // Add blog content for home page
    Route::get('/view-homeblog', [HomeblogController::class, 'viewHomeblog']);
    Route::get('/add-homeblog', [HomeblogController::class, 'addHomeblog']);
    Route::post('post-homeblog', [HomeblogController::class, 'postHomeblog']);
    Route::get('edit-bloghome/{uuid}', [HomeblogController::class, 'editHomeblog']);
    Route::put('update-bloghome/{uuid}', [HomeblogController::class, 'updateHomeblog']);
    Route::delete('delete-bloghome/{uuid}', [HomeblogController::class, 'deleteHomeblog']);
    Route::get('view-bloghome/{uuid}', [HomeblogController::class, 'showHomeblog']);

    // Blog Page
    Route::get('/view-blog', [BlogController::class, 'viewBlog']);
    Route::get('/add-blog', [BlogController::class, 'addBlog']);
    Route::post('/post-blog', [BlogController::class, 'postBlog']);
    Route::get('/single-blog/{uuid}', [BlogController::class, 'singleBlog']);
    Route::get('/edit-blog/{uuid}', [BlogController::class, 'editBlog']);
    Route::post('/update-blog/{uuid}', [BlogController::class, 'updateBlog']);
    Route::delete('/delete-blog/{uuid}', [BlogController::class, 'deleteBlog']);
    Route::delete('delete-blog-list/{uuid}', [BlogController::class, 'deleteBlogList']);

    // View contact informations of user by admin
    Route::get('/view-contact', [ContactinfoController::class, 'viewContact']);
    Route::get('single-contact/{id}', [ContactinfoController::class, 'singleContact']);
    Route::delete('delete-contact/{id}', [ContactinfoController::class, 'deleteContact']);

    // View Contact footer
    Route::get('/view-footercontact', [FootercontactController::class, 'viewfooterContact']);
    Route::get('single-footercontact/{id}', [FootercontactController::class, 'singlefooterContact']);
    Route::delete('delete-footercontact/{id}', [FootercontactController::class, 'deletefooterContact']);

    // Reward claimed Members Details
    Route::get('/view-members', [MemberController::class, 'viewMembers']);
    Route::get('/view-single-members/{id}', [MemberController::class, 'viewSingleMembers']);
    Route::post('/update-claimdate/{id}', [MemberController::class, 'UpdateClaimdate']);
    Route::delete('/delete-claimedreward/{id}', [MemberController::class, 'DeleteClaimedReward']);

    // Reward status routes
    Route::post('/update-reward-status/{id}', [MemberController::class, 'updateRewardStatusAndTime'])->name('update.reward.status');
    Route::post('/toggle-claim-status/{id}', [MemberController::class, 'toggleClaimStatus'])->name('toggle.claim.status');

    // Monthly Reward Report
    Route::get('/download-report', [MemberController::class, 'downloadMonthlyReport']);

    // ============ FRANCHISE ROUTES (COMPLETE) ============
    Route::get('/view-franchise', [FranchiseController::class, 'viewFranchise']);
    Route::get('single-franchise/{id}', [FranchiseController::class, 'singleFranchise']);
    Route::delete('delete-franchise/{id}', [FranchiseController::class, 'deleteFranchise']);
    Route::post('restore-franchise/{id}', [FranchiseController::class, 'restoreFranchise']);  // ✅ Added
   

    // Dashboard
    Route::get('/admin-dashboard', [dashboardController::class, 'index']);
});

// Public Routes (No middleware)
Route::get('/get-rewards', function() {
    return "this is get reward section";
});

Route::get('/qrs/{id}/show', [QrController::class, 'show'])->name('qrcode.show');
Route::get('/qrs/{id}/edit', [QrController::class, 'edit'])->name('qrcode.edit');
Route::put('/qrs/{id}', [QrController::class, 'update'])->name('qrcode.update');
Route::delete('/qrs/{id}', [QrController::class, 'destroy'])->name('qrcode.destroy');

Route::post('/update-reward-status/{id}', [MemberController::class, 'updateRewardStatusAndTime'])->name('update.reward.status');
Route::post('/toggle-claim-status/{id}', [MemberController::class, 'toggleClaimStatus'])->name('toggle.claim.status');
Route::get('/get-reward-details/{id}', [MemberController::class, 'getRewardDetails'])->name('get.reward.details');




// Admin Password Reset Routes
Route::get('/admin/forgot-password', [AutheticateController::class, 'showForgotForm'])->name('admin.password.request');
Route::post('/admin/forgot-password', [AutheticateController::class, 'sendResetLink'])->name('admin.password.email');
Route::get('/admin/reset-password/{token}', [AutheticateController::class, 'showResetForm'])->name('admin.password.reset');
Route::post('/admin/reset-password', [AutheticateController::class, 'resetPassword'])->name('admin.password.update');

// Admin Change Password Route (inside middleware group)
Route::middleware([CheckUserRole::class . ':1'])->group(function () {
    Route::get('/admin/change-password', [AutheticateController::class, 'showChangePasswordForm'])->name('admin.password.change.form');
    Route::post('/admin/change-password', [AutheticateController::class, 'changePassword'])->name('admin.password.change');
});