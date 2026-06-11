<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class HomeBlogApiController extends Controller
{
    // Store new home page blog with word limit validation
    public function store(Request $request)
    {
        // Custom validation for word limit
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'description' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // Count words in the description
                    $wordCount = str_word_count($value);
                    $maxWords = 60; // Maximum allowed words
                    
                    if ($wordCount > $maxWords) {
                        $fail("The {$attribute} must not exceed {$maxWords} words. Currently {$wordCount} words.");
                    }
                },
            ],
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/home-blogs'), $imageName);
            $imagePath = 'uploads/home-blogs/' . $imageName;
        }
        
        // Generate UUID
        $uuid = (string) Str::uuid();
        
        // Insert into database
        $blogId = DB::table('home_page_blog_page')->insertGetId([
            'uuid' => $uuid,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'image' => $imagePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Get the inserted blog
        $blog = DB::table('home_page_blog_page')->where('id', $blogId)->first();
        $blog->image_url = asset($blog->image);
        
        return response()->json([
            'success' => true,
            'message' => 'Blog created successfully',
            'data' => $blog
        ], 201);
    }
    
    // Update existing blog with word limit validation
    public function update(Request $request, $id)
    {
        // Find the blog
        $blog = DB::table('home_page_blog_page')
            ->where('uuid', $id)
            ->orWhere('id', $id)
            ->first();
            
        if (!$blog) {
            return response()->json(['message' => 'Blog not found'], 404);
        }
        
        // Validation with word limit
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'subtitle' => 'sometimes|required|string|max:255',
            'description' => [
                'sometimes',
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $wordCount = str_word_count($value);
                    $maxWords = 60;
                    
                    if ($wordCount > $maxWords) {
                        $fail("The {$attribute} must not exceed {$maxWords} words. Currently {$wordCount} words.");
                    }
                },
            ],
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Prepare update data
        $updateData = [];
        
        if ($request->has('title')) {
            $updateData['title'] = $request->title;
        }
        
        if ($request->has('subtitle')) {
            $updateData['subtitle'] = $request->subtitle;
        }
        
        if ($request->has('description')) {
            $updateData['description'] = $request->description;
        }
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($blog->image && file_exists(public_path($blog->image))) {
                unlink(public_path($blog->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/home-blogs'), $imageName);
            $updateData['image'] = 'uploads/home-blogs/' . $imageName;
        }
        
        $updateData['updated_at'] = now();
        
        // Update database
        DB::table('home_page_blog_page')
            ->where('id', $blog->id)
            ->update($updateData);
        
        // Get updated blog
        $updatedBlog = DB::table('home_page_blog_page')->where('id', $blog->id)->first();
        $updatedBlog->image_url = asset($updatedBlog->image);
        
        return response()->json([
            'success' => true,
            'message' => 'Blog updated successfully',
            'data' => $updatedBlog
        ]);
    }
    
    // Get all blogs for homepage listing
    public function index(){
        $blogs = DB::table('home_page_blog_page')
            ->orderBy('created_at', 'desc')
            ->get();

        foreach($blogs as $blog){
            $blog->image_url = asset($blog->image);
            $blog->uuid = $blog->uuid;
            // Add word count to response for debugging (optional)
            $blog->word_count = str_word_count($blog->description);
        }
        
        return response()->json($blogs);
    }
    
    // Get single blog for detail page (by ID or UUID)
    public function getFullBlog($id)
    {
        // Try to find by UUID first, then by ID
        $homeBlog = DB::table('home_page_blog_page')
            ->where('uuid', $id)
            ->orWhere('id', $id)
            ->first();
            
        if(!$homeBlog){
            return response()->json(['message' => 'Blog not found'], 404);
        }
        
        // Add word count to response (optional)
        $homeBlog->word_count = str_word_count($homeBlog->description);
        
        // First try to find by home_blog_id
        $blog = DB::table('blogs')
            ->where('home_blog_id', $homeBlog->id)
            ->first();
        
        // If not found, try to find by matching title (fallback)
        if(!$blog){
            $blog = DB::table('blogs')
                ->where('title', 'LIKE', '%' . $homeBlog->title . '%')
                ->first();
        }
        
        // If no detailed blog exists, return the simple blog data
        if(!$blog){
            return response()->json([
                'hero' => [
                    'backgroundImage' => [
                        'src' => asset($homeBlog->image),
                        'alt' => $homeBlog->title
                    ],
                    'title' => $homeBlog->title,
                    'description' => $homeBlog->subtitle ?? $homeBlog->description,
                    'word_count' => str_word_count($homeBlog->description) // Add word count
                ],
                'sections' => [
                    [
                        'title' => $homeBlog->title,
                        'description' => $homeBlog->description,
                        'word_count' => str_word_count($homeBlog->description), // Add word count
                        'image' => [
                            'src' => asset($homeBlog->image),
                            'alt' => $homeBlog->title
                        ]
                    ]
                ]
            ]);
        }
        
        // Return detailed blog with sections
        $blog->background_image_url = asset($blog->background_image);
        $blog->uuid = $homeBlog->uuid;

        $blogLists = DB::table('blog_lists')
            ->where('blog_id', $blog->id)
            ->get()
            ->map(function ($item) {
                return [
                    'title' => $item->blog_title,
                    'description' => $item->blog_description,
                    'image' => [
                        'src' => asset($item->blog_image),
                        'alt' => $item->blog_title
                    ]
                ];
            });
            
        return response()->json([
            'hero' => [
                'backgroundImage' => [
                    'src' => asset($blog->background_image),
                    'alt' => $blog->title
                ],
                'title' => $blog->title,
                'description' => $blog->description
            ],
            'sections' => $blogLists
        ]);
    }
    
    // Optional: Helper method to check word count before saving
    private function validateWordCount($description, $maxWords = 60)
    {
        $wordCount = str_word_count($description);
        return [
            'valid' => $wordCount <= $maxWords,
            'count' => $wordCount,
            'max' => $maxWords,
            'message' => $wordCount > $maxWords 
                ? "Description exceeds {$maxWords} words. Current count: {$wordCount} words."
                : null
        ];
    }
}