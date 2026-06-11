<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class QrController extends Controller
{
    
    public function admindashboard(){
        return view('layouts.admindashboard');
    }
   public function viewCreatepage(){
    return view('qrs.create');
   }
   
   public function ViewIndexpage(){
       $qr = DB::table('qrcode')->get();
      return view('qrs.index',compact('qr'));
   }

 public function storeUrl(Request $request){
    $request->validate(['url'=>'required|url']);

    $file = uniqid().'.svg';
    $svg  = QrCode::format('svg')->size(300)->margin(1)->generate($request->url);

    Storage::disk('public')->put('qrcodes/'.$file, $svg);
        Log::error($svg);
        Log::error($file);


    DB::table('qrcode')->insert([
        'url' => $request->url,
        'qr_image' => 'qrcodes/'.$file,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
 
    return back()->with('ok','QR saved (SVG).');
}

public function show($id)
{
    $qrcode = DB::table('qrcode')->find($id);
    abort_unless($qrcode, 404);
    return view('qrs.show', compact('qrcode'));
}
public function edit($id)
{
    $qrcode = DB::table('qrcode')->find($id);
    abort_unless($qrcode, 404);
    return view('qrs.edit', compact('qrcode'));
}

public function update(Request $request, $id)
{
    $request->validate(['url' => 'required|url']);
    $row = DB::table('qrcode')->find($id);
    abort_unless($row, 404);
    $filePath = $row->qr_image ?: ('qrcodes/'.uniqid().'.svg');
    $svg = QrCode::format('svg')->size(300)->margin(1)->generate($request->url);
    Storage::disk('public')->put($filePath, $svg);
    DB::table('qrcode')->where('id', $id)->update([
        'url'=> $request->url,
        'qr_image'   => $filePath,
        'updated_at' => now(),
    ]);

    return redirect()->route('qrcode.create')->with('ok', 'QR updated.');
}

public function destroy($id)
{
    $row = DB::table('qrcode')->find($id);
    if ($row && $row->qr_image) {
        Storage::disk('public')->delete($row->qr_image);
    }
    DB::table('qrcode')->where('id', $id)->delete();
    return back()->with('ok', 'QR deleted.');
}
    

   
}
