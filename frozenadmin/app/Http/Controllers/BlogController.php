<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


use Illuminate\Http\Request;

class BlogController extends Controller
{
public function viewBlog(Request $request)
{
    $loginId = Auth::id();

    // Search input
    $search = $request->input('search');

    // Query
    $query = DB::table('blogs')
        ->where('loginid', $loginId);

    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%$search%")
              ->orWhere('description', 'LIKE', "%$search%");
        });
    }

    // PAGINATION (10 Per Page)
    $blogs = $query->orderBy('created_at', 'desc')->paginate(5);

    // Attach sub blogs count
    foreach ($blogs as $blog) {
        $blog->lists = DB::table('blog_lists')
            ->where('blog_id', $blog->id)
            ->get();
    }

    return view('blog.view-blog', compact('blogs', 'search'));
}

    // public function addBlog(){
    //     $loginId = Auth::id();
    //     $blogs = DB::table('home_page_blog_page')
    //     ->select('id','title')->where('loginId',$loginId)->get();
    //     return view('blog.add-blog',compact('blogs'));
    // }

    public function addBlog(){
    $loginId = Auth::id();

    // Get blog IDs that are already used
    $usedBlogs = DB::table('blogs')
        ->pluck('home_blog_id')
        ->toArray();

    // Show only blogs that are NOT used
    $blogs = DB::table('home_page_blog_page')
        ->select('id','title')
        ->where('loginId', $loginId)
        ->whereNotIn('id', $usedBlogs)
        ->get();

    return view('blog.add-blog',compact('blogs'));
}


public function postBlog(Request $request)
    {
        // Dynamic Validation FIXED
        $rules = [
            'home_blog_id' => 'required',
            'background_image' => 'required|image|mimes:jpeg,png,jpg',
            'title' => 'required|string',
            'description' => 'required|string',
        ];

        // validate dynamic items
        foreach ($request->blog_list as $key => $value) {
            $rules["blog_list.$key.title"] = 'required|string';
            $rules["blog_list.$key.description"] = 'required|string';
            $rules["blog_list.$key.image"] = 'required|image|mimes:jpeg,png,jpg';
        }

        $request->validate($rules);

        $loginId = Auth::id();

        // Save Background Image
        $bgImage = $request->file('background_image');
        $bgImageName = time() . '_' . $bgImage->getClientOriginalName();
        $bgImage->move(public_path('images/blog'), $bgImageName);
        $bgImagePath = 'images/blog/' . $bgImageName;

        // Insert main blog
        $blogId = DB::table('blogs')->insertGetId([
            'uuid' => Str::uuid(),
            'loginid' => $loginId,
            'home_blog_id' => $request->home_blog_id,
            'background_image' => $bgImagePath,
            'title' => $request->title,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        // Insert Blog List Items
        foreach ($request->blog_list as $item) {

            // Skip removed items
            if (!isset($item['image']) || !($item['image'] instanceof \Illuminate\Http\UploadedFile)) {
                continue;
            }

            // upload image
            $image = $item['image'];
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images/blog'), $imageName);
            $imagePath = 'images/blog/' . $imageName;

            // insert
            DB::table('blog_lists')->insert([
                'uuid' => Str::uuid(),
                'blog_id' => $blogId,
                'blog_title' => $item['title'],
                'blog_description' => $item['description'],
                'blog_image' => $imagePath,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect('view-blog')->with('success', 'Blog Added Successfully!');
    }

public function singleBlog($uuid)
{
    $loginId = Auth::id();

    // Fetch blog by uuid
    $blog = DB::table('blogs')
        ->where('uuid', $uuid)
        ->where('loginid', $loginId)
        ->first();

    if (!$blog) {
        return redirect()->back()->with('error', 'Blog not found');
    }

    // Fetch related blog_lists using blog->id
    $blogLists = DB::table('blog_lists')
        ->where('blog_id', $blog->id)
        ->get();

    return view('blog.single-blog', compact('blog', 'blogLists'));
}

public function editBlog($uuid){
     $loginId = Auth::id();

     $blog = DB::table('blogs')
     ->where('uuid',$uuid)->where('loginid',$loginId)->first();

     $subBlogs = DB::table('blog_lists')->where('blog_id',$blog->id)->get();

     $homeBlog = DB::table('home_page_blog_page')
        ->where('id', $blog->home_blog_id)
        ->first();

     return view('blog.edit-blog',compact('blog','subBlogs','homeBlog'));
    }

   public function deleteBlogList($uuid)
{
    DB::table('blog_lists')->where('uuid', $uuid)->delete();

    return redirect()->back()->with('success', 'Sub blog deleted successfully');
}

    public function updateBlog(Request $request, $uuid)
{
    $blog = DB::table('blogs')->where('uuid', $uuid)->first();
    if (!$blog) abort(404);

    // Validation
    $request->validate([
        'title'              => 'required',
        'description'        => 'required',
        'background_image'   => 'nullable|image|mimes:jpg,jpeg,png',
        'sub_title.*'        => 'required',
        'sub_description.*'  => 'required',
        'sub_image.*'        => 'nullable|image|mimes:jpg,jpeg,png',
    ]);

    /*----------------------------------------------
        Update MAIN BLOG
    ----------------------------------------------*/
    $backgroundImage = $blog->background_image;

    if ($request->hasFile('background_image')) {
        $img = $request->file('background_image');
        $imgName = time() . '_' . $img->getClientOriginalName();
        $img->move(public_path('images/blog'), $imgName);
        $backgroundImage = 'images/blog/' . $imgName;
    }

    DB::table('blogs')
        ->where('uuid', $uuid)
        ->update([
            'title'         => $request->title,
            'description'   => $request->description,
            'background_image' => $backgroundImage,
            'updated_at'    => now(),
        ]);

    /*----------------------------------------------
        GET EXISTING SUB BLOG UUIDS
    ----------------------------------------------*/
    $existingSubUuids = DB::table('blog_lists')
        ->where('blog_id', $blog->id)
        ->pluck('uuid')
        ->toArray();
    
    $submittedUuids = $request->sub_uuid ?? [];
    
    // DELETE sub blogs that are not in the submitted list
    $toDelete = array_diff($existingSubUuids, $submittedUuids);
    foreach ($toDelete as $deleteUuid) {
        $sub = DB::table('blog_lists')->where('uuid', $deleteUuid)->first();
        if ($sub && $sub->blog_image) {
            $imgPath = public_path($sub->blog_image);
            if (file_exists($imgPath)) {
                unlink($imgPath);
            }
        }
        DB::table('blog_lists')->where('uuid', $deleteUuid)->delete();
    }
    
    /*----------------------------------------------
        UPDATE EXISTING OR INSERT NEW SUB BLOGS
    ----------------------------------------------*/
    foreach ($request->sub_title as $index => $title) {
        $description = $request->sub_description[$index] ?? '';
        $imageFile = $request->file('sub_image')[$index] ?? null;
        $subUuid = $request->sub_uuid[$index] ?? null;
        
        // Check if this is an existing sub blog (has UUID)
        if ($subUuid && in_array($subUuid, $existingSubUuids)) {
            // UPDATE existing sub blog
            $sub = DB::table('blog_lists')->where('uuid', $subUuid)->first();
            $subImage = $sub->blog_image;
            
            if ($imageFile) {
                // Delete old image
                if ($subImage && file_exists(public_path($subImage))) {
                    unlink(public_path($subImage));
                }
                $imgName = time() . '_' . $imageFile->getClientOriginalName();
                $imageFile->move(public_path('images/blog'), $imgName);
                $subImage = 'images/blog/' . $imgName;
            }
            
            DB::table('blog_lists')
                ->where('uuid', $subUuid)
                ->update([
                    'blog_title'       => $title,
                    'blog_description' => $description,
                    'blog_image'       => $subImage,
                    'updated_at'       => now(),
                ]);
        } else {
            // INSERT new sub blog (no UUID provided)
            $subImage = null;
            
            if ($imageFile) {
                $imgName = time() . '_' . $imageFile->getClientOriginalName();
                $imageFile->move(public_path('images/blog'), $imgName);
                $subImage = 'images/blog/' . $imgName;
            }
            
            DB::table('blog_lists')->insert([
                'uuid'             => (string) Str::uuid(),
                'blog_id'          => $blog->id,
                'blog_title'       => $title,
                'blog_description' => $description,
                'blog_image'       => $subImage,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }
    }

    return redirect()->to('view-blog')->with('success', 'Blog updated successfully!');
}

    public function deleteBlog($uuid)
{
    $loginId = Auth::id();

    // Get blog
    $blog = DB::table('blogs')
        ->where('uuid', $uuid)
        ->where('loginid', $loginId)
        ->first();

    if (!$blog) {
        return redirect()->back()->with('error', 'Blog not found!');
    }

    // MAIN IMAGE DELETE
    if (!empty($blog->background_image)) {
        $bgPath = public_path($blog->background_image);
        if (file_exists($bgPath)) {
            unlink($bgPath);
        }
    }

    // SUB BLOGS
    $subBlogs = DB::table('blog_lists')->where('blog_id', $blog->id)->get();

    // DELETE SUB IMAGES
    foreach ($subBlogs as $sb) {
        if (!empty($sb->blog_image)) {
            $imgPath = public_path($sb->blog_image);
            if (file_exists($imgPath)) {
                unlink($imgPath);
            }
        }
    }

    // DELETE SUB BLOG ROWS
    DB::table('blog_lists')->where('blog_id', $blog->id)->delete();

    // DELETE MAIN BLOG
    DB::table('blogs')->where('id', $blog->id)->delete();

    return redirect('view-blog')->with('success', 'Blog deleted successfully!');
}

}
