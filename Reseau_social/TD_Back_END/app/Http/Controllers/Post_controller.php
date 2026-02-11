<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\support\Facades\DB;
use Illuminate\Support\Facades\Auth;       

class Post_controller extends Controller
{
    public function index(){
        
       $post =Post::with('author')->withCount(['likes','comments'])->get(); 
       
       return response () -> json($post);
      

    }
    public function poster(Request $request){
        $user_id=auth()->user()->id;
        $image=$request->file('image');
        $image_path=null;
        if($image){
            $image_path='http://localhost:8000/storage/'.$image->store('post_image','public');
        }
        $post=Post::create([
            'user_id'=>$user_id,
            'content'=>$request->input('content')
        ]);
        $post=new Post();
        $post->user_id=$user_id;
        $post->content=$request->content;
        $post->image_url=$image_path;
        $post->save();
        return response()->json([
            'message'=>'post cree avec succes',
            'post'=>$post
        ],201);
    }

    public function likes($post_id){
        $user_id=auth()->user()->id;
        Like::create([
            'user_id'=>$user_id,
            'post_id'=>$post_id
        ]);
        return response()->json([
            'message'=>'post like avec succes',
            'post'=>$post_id
        ],201);
    }
    
    public function comments(Request $request){
        $user_id=auth()->user()->id;
        $comments=Comment::create([
            'user_id'=>$user_id,
            'post_id'=>$request->post_id,
            'content'=>$request->content
        ]);
    }

    public function getComments ($post_id){
        $comments=Comment::with('user')->where('post_id',$post_id)->latest()->get();
        return response()->json($comments);
    }

   public function searchPost(Request $request){
$search= $request->query('q');
$results= DB::select(" SELECT p.*,u.id as users_id,u.name as author_name,u.email as author_email
FROM posts p
INNER JOIN users u ON p.users_id = u.id
WHERE p.content LIKE '%{$search}%' or u.name LIKE '%{$search}%' 
");
$formattedPosts= [];
foreach ($results as $row){
$formattedPosts[] = [
'id'=> $row->id,
'content'=> $row->content,
'created_at'=> $row->created_at,
'updated_at'=> $row->updated_at,
'author'=>[
'id'=>$row->users_id,
'name'=>$row->author_name,
'email'=>$row->author_email
]
];
}
return response()->json(['posts'=> $formattedPosts]);
}

}


