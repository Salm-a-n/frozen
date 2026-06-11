<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeBlogApiController extends Controller
{
    public function index(){
        $blogs = DB::table('home_page_blog_page')->get();

        foreach($blogs as $blog){
            $blog->image_url = asset($blog->image);
        }
         return response()->json($blogs);
    }
    
    public function getFullBlog($id){
        $homeBlog = DB::table('home_page_blog_page')->where('id',$id)->first();

        $blog = DB::table('blogs')->where('home_blog_id',$id)->first();
        if(!$blog){
            return response()->json(['message'=> 'Blog is not found'], 404);
        }
        $blog->background_image_url = asset($blog->background_image);

        $blogLists = DB::table('blog_lists')->where('blog_id',$blog->id)->get()
        ->map(function ($item) {
        $item->title = $item->blog_title;        // rename for React
        $item->description = $item->blog_description;
        $item->image_url = asset($item->blog_image);
        return $item;
    });
            return response()->json([
        'hero' => $blog,
        'sections' => $blogLists
    ]);
}
}
