<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class RewardmessageController extends Controller
{
    // public function viewMessage(Request $request){
    //     $loginId = Auth::id();
    //     $search = $request->input('search');
    //     $query = DB::table('rewards')->
    //     join('reward_type','rewards.reward_type_id', '=', 'reward_type.id')
    //     ->where('rewards.loginid',$loginId)
    //     ->select(
    //         'rewards.id',
    //         'rewards.message',
    //         'rewards.created_at',
    //         'reward_type.type as reward_type',
    //     );
    //     if (!empty($search)) {
    //     $query->where(function ($q) use ($search) {
    //         $q->where('reward_type.type', 'like', "%{$search}%")
    //           ->orWhere('rewards.message', 'like', "%{$search}%");
    //     });
    // }

    //      $rewards = $query->orderBy('rewards.id', 'desc')->paginate(5);
    //      $rewards->appends(['search' => $search]);

    //     return view('rewards.view-rewards',compact('rewards'));
    // }

    public function viewMessage(Request $request)
{
    $loginId = Auth::id();
    $search = $request->input('search');
    $showDeleted = $request->input('show_deleted'); // ✅ for restore button toggle

    $query = DB::table('rewards')
        ->join('reward_type','rewards.reward_type_id', '=', 'reward_type.id')
        ->where('rewards.loginid',$loginId)
        ->select(
            'rewards.id',
            'rewards.message',
            'rewards.created_at',
            'reward_type.type as reward_type',
            'rewards.deleted_at'
        );

    // ✅ Show deleted items only if "Restore" mode is active
    if ($showDeleted) {
        $query->whereNotNull('rewards.deleted_at');
    } else {
        $query->whereNull('rewards.deleted_at');
    }

    // ✅ Search
    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('reward_type.type', 'like', "%{$search}%")
              ->orWhere('rewards.message', 'like', "%{$search}%");
        });
    }

    $rewards = $query->orderBy('rewards.id', 'desc')->paginate(5);
    $rewards->appends(['search' => $search, 'show_deleted' => $showDeleted]);

    return view('rewards.view-rewards', compact('rewards', 'search', 'showDeleted'));
}


    public function addMessage(){
        $loginId = Auth::id();
        $reward_type = DB::table('reward_type')->where('login_id',$loginId)->get();
        return view('rewards.add-reward',compact('reward_type'));
    }

public function postMessage(Request $request)
{
    $loginId = Auth::id();

    $request->validate([
        'reward_type' => 'required|exists:reward_type,id',

        'reward_message' => [
            'required',
            'string',
            'max:150', // ✅ MUST match DB column size

            // ❌ block only garbage special characters
            function ($attribute, $value, $fail) {
                if (!preg_match('/[a-zA-Z0-9]/', $value)) {
                    $fail('Invalid input. Please enter a valid reward message.');
                }
            },
        ],
    ]);

    DB::table('rewards')->insert([
        'loginid'         => $loginId,
        'reward_type_id'  => $request->reward_type,
        'message'         => trim($request->reward_message),
        'created_at'      => now(),
        'updated_at'      => now(),
    ]);

    return redirect('viewreward-message')
        ->with('success', 'Reward added successfully!');
}


    public function EditMessage($id){
        $loginId =Auth::id();
        $reward = DB::table('rewards')
        ->join('reward_type', 'rewards.reward_type_id', '=', 'reward_type.id')
        ->select('rewards.*', 'reward_type.type as reward_type_name')
        ->where('rewards.id', $id)
        ->where('rewards.loginid', $loginId)
        ->first();
        if (!$reward) {
        return redirect('viewreward-message')->with('error', 'Reward not found.');
    }
     $rewardTypes = DB::table('reward_type')->where('login_id', $loginId)->get();

    return view('rewards.edit-reward', compact('reward', 'rewardTypes'));

    }

    public function UpdateMessage(Request $request, $id)
{
    $request->validate([
        'reward_type_id' => 'required|integer',
        'message' => 'required|string|max:255',
    ]);

    $reward = DB::table('rewards')->where('id', $id)->first();

    if (!$reward) {
        return redirect('viewreward-message')->with('error', 'Reward not found.');
    }

    DB::table('rewards')->where('id', $id)->update([
        'reward_type_id' => $request->reward_type_id,
        'message' => $request->message,
        'updated_at' => now(),
    ]);

    return redirect('viewreward-message')->with('success', 'Reward updated successfully!');
}

public function singleView($id)
{
    $loginId = Auth::id();

    $reward = DB::table('rewards')
        ->join('reward_type', 'rewards.reward_type_id', '=', 'reward_type.id')
        ->select('rewards.*', 'reward_type.type as reward_type_name')
        ->where('rewards.id', $id)
        ->where('rewards.loginid', $loginId)
        ->first();

    if (!$reward) {
        return redirect('viewreward-message')->with('error', 'Reward not found.');
    }

    return view('rewards.singleview-reward', compact('reward'));
}

// Soft delete
public function deleteMessage($id)
{
    DB::table('rewards')->where('id', $id)->update([
        'deleted_at' => now(),
    ]);

    return redirect('viewreward-message')->with('success', 'Reward moved to trash!');
}

// Restore deleted record
public function restoreMessage($id)
{
    DB::table('rewards')->where('id', $id)->update([
        'deleted_at' => null,
    ]);

    return redirect('viewreward-message?show_deleted=1')->with('success', 'Reward restored successfully!');
}

    
}
