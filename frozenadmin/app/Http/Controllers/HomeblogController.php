<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class HomeblogController extends Controller
{
    public function viewHomeblog(Request $request)
{
    $loginId = Auth::id();
    $search = $request->input('search');

    $query = DB::table('home_page_blog_page')
                ->where('loginId', $loginId);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('subtitle', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    $blogs = $query->orderBy('created_at', 'desc')
                   ->paginate(3)   // 5 per page
                   ->appends(['search' => $search]); // Keep search query during pagination

    return view('blog-home.view-bloghome', compact('blogs', 'search'));
}

    public function addHomeblog()
    {
        return view('blog-home.add-bloghome');
    }
    public function postHomeblog(Request $request){
    $loginId = Auth::id();
    $request->validate([
        'title' =>'required|string|max:255',
        'subtitle' =>'required|string|max:255',
        'description' => 'required|string',
        'image' => 'required|image|mimes:jpg,jpeg,png'
    ]);
    
    // Create directory with full permissions
    $destinationPath = public_path('images/blog');
    
    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }
    
    // Also ensure parent directory is writable
    if (!is_writable($destinationPath)) {
        chmod($destinationPath, 0777);
    }
    
    $imagePath = null;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $image->getClientOriginalName());
        
        // Use move_uploaded_file directly as fallback
        try {
            $image->move($destinationPath, $imageName);
        } catch (\Exception $e) {
            // Fallback: copy the file manually
            $tempPath = $image->getPathname();
            $newPath = $destinationPath . '/' . $imageName;
            copy($tempPath, $newPath);
        }
        
        $imagePath = 'images/blog/' . $imageName;
    }

    DB::table('home_page_blog_page')->insert([
        'loginId' => $loginId,
        'uuid' => (string) Str::uuid(),
        'title' => $request->title,
        'subtitle' => $request->subtitle,
        'description' => $request->description,
        'image' => $imagePath,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    
    return redirect()->to('view-homeblog')->with('success', 'Home page blog added successfully!');
}
public function editHomeblog($uuid)
{
    $loginId = Auth::id();

    $blog = DB::table('home_page_blog_page')
                ->where('uuid', $uuid)
                ->where('loginId', $loginId)
                ->first();

    if (!$blog) {
        return redirect('view-homeblog')->with('error', 'Blog not found!');
    }

    return view('blog-home.edit-bloghome', compact('blog'));
}

public function updateHomeblog(Request $request, $uuid)
{
    $loginId = Auth::id();

    $request->validate([
        'title' => 'required|string|max:255',
        'subtitle' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png', 
    ]);

    $blog = DB::table('home_page_blog_page')
                ->where('uuid', $uuid)
                ->where('loginId', $loginId)
                ->first();

    if (!$blog) {
        return redirect('view-homeblog')->with('error', 'Home page blog not found!');
    }

    $imagePath = $blog->image;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('images/blog'), $imageName);
        $imagePath = 'images/blog/' . $imageName;
    }

    DB::table('home_page_blog_page')
        ->where('uuid', $uuid)
        ->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'image' => $imagePath,
            'updated_at' => now(),
        ]);

    return redirect('view-homeblog')->with('success', 'Home page blog updated successfully!');
}

public function deleteHomeblog($uuid)
{
    $loginId = Auth::id();

    $blog = DB::table('home_page_blog_page')
                ->where('uuid', $uuid)
                ->where('loginId', $loginId)
                ->first();

    if (!$blog) {
        return redirect('view-homeblog')->with('error', 'Home page blog not found or unauthorized!');
    }

    DB::table('home_page_blog_page')
        ->where('uuid', $uuid)
        ->delete();

    return redirect('view-homeblog')->with('success', 'Home page blog deleted successfully!');
}

public function showHomeblog($uuid)
{
    $loginId = Auth::id();

    $blog = DB::table('home_page_blog_page')
                ->where('uuid', $uuid)
                ->where('loginId', $loginId)
                ->first();

    if (!$blog) {
        return redirect('view-homeblog')->with('error', 'Blog not found!');
    }

    return view('blog-home.singleview-bloghome', compact('blog'));
}


}
