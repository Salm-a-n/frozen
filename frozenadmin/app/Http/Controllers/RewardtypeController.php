<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RewardtypeController extends Controller
{
    // View Reward-type
      public function viewType(Request $request){
        $loginId = Auth::id();
        $search = $request->input('search');
        $query  = DB::table('reward_type')->where('login_id',$loginId);

        if (!empty($search)) {
        $query ->where('type', 'like', '%' . $search . '%');
        }

        $reward_type = $query->orderBy('id', 'desc')->paginate(5);
        return view('reward-type.view-rewardtype',compact('reward_type','search'));
        }

    public function addType(){
        return view("reward-type.add-rewardtype");
    }

    // Store Reward-type
   public function postType(Request $request)
{
    $request->validate([
        'reward_type' => [
            'required',
            'string',
            'max:255',

            // 🔥 THIS LINE BLOCKS ONLY-SPECIAL-CHAR INPUT
            'regex:/[a-zA-Z]/',

            // Custom rule
            function ($attribute, $value, $fail) {
                $normalized = str_replace(' ', '', strtolower(trim($value)));

                if ($normalized === 'rarebigwin') {
                    $fail('You cannot add this reward type.');
                }
            }
        ]
    ], [
        'reward_type.regex' => 'Invalid input. Please enter a valid reward type.'
    ]);

    // Prevent duplicate reward types
    $exists = DB::table('reward_type')
        ->whereRaw('LOWER(REPLACE(type, " ", "")) = ?', [
            str_replace(' ', '', strtolower($request->reward_type))
        ])
        ->exists();

    if ($exists) {
        return back()
            ->withErrors(['reward_type' => 'This reward type already exists.'])
            ->withInput();
    }

    DB::table('reward_type')->insert([
        'type'        => $request->reward_type,
        'login_id'    => Auth::id(),
        'created_at'  => now(),
        'updated_at'  => now(),
    ]);

    return redirect('viewreward-type')
        ->with('success', 'Reward type added successfully!');
}


  // Edit Reward-type
  public function editType($id){
    $edit_type = DB::table('reward_type')->find($id);

    if ($edit_type && str_replace(' ', '', strtolower(trim($edit_type->type))) === 'rarebigwin') {
    return redirect('viewreward-type')->with('error', 'You cannot edit this reward type.');
}

    return view('reward-type.edit-rewardtype',compact('edit_type'));
  }

  // Update Reward-type
//   public function updateType(Request $request, $id){
//     $edit_type = DB::table('reward_type')->find($id);

//      if ($edit_type && str_replace(' ', '', strtolower(trim($edit_type->type))) === 'rarebigwin') {
//     return redirect('viewreward-type')->with('error', 'You cannot Update this reward type.');
// }

//      $request->validate([
//         'reward_type' => 'required|string|max:255',
//     ]);
//       DB::table('reward_type')
//         ->where('id', $id)
//         ->update([
//             'type' => $request->reward_type,
//             'updated_at' => now(),
//         ]);

//     return redirect()->to('viewreward-type')->with('success', 'Reward type updated successfully!');
//   }

public function updateType(Request $request, $id)
{
    $edit_type = DB::table('reward_type')->find($id);

    if (!$edit_type) {
        return redirect('viewreward-type')->with('error', 'Reward type not found.');
    }

    // Block editing rarebigwin
    if (str_replace(' ', '', strtolower(trim($edit_type->type))) === 'rarebigwin') {
        return redirect('viewreward-type')->with('error', 'You cannot update this reward type.');
    }

    // Validate input + rarebigwin block
    $request->validate([
        'reward_type' => [
            'required',
            'string',
            'max:255',
            function ($attribute, $value, $fail) use ($id) {
                $normalized = str_replace(' ', '', strtolower(trim($value)));

                // Block rarebigwin name
                if ($normalized === 'rarebigwin') {
                    $fail('You cannot use this reward type name.');
                }

                // Duplicate check EXCLUDING current ID
                $exists = DB::table('reward_type')
                    ->whereRaw('LOWER(REPLACE(type, " ", "")) = ?', [$normalized])
                    ->where('id', '!=', $id)
                    ->exists();

                if ($exists) {
                    $fail('This reward type already exists.');
                }
            }
        ]
    ]);

    DB::table('reward_type')
        ->where('id', $id)
        ->update([  
            'type' => $request->reward_type,
            'updated_at' => now(),
        ]);

    return redirect('viewreward-type')->with('success', 'Reward type updated successfully!');
}

  public function deleteType($id){
     $type = DB::table('reward_type')->find($id);

    if ($type && str_replace(' ', '', strtolower(trim($type->type))) === 'rarebigwin') {
    return redirect('viewreward-type')->with('error', 'You cannot delete this reward type.');
}
    DB::table('reward_type')->where('id',$id)->delete();
    return redirect('viewreward-type')->with('success','Reward type deleted successfully!');
  }
}
