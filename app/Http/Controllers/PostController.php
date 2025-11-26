<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController
{
        function index(){
$data=Post::Paginate(10);
return view('post.index',['posts'=>$data,"pageTitle"=>"Blog"]);

        }
        function show($id)
        {
       $post=Post::find($id);
       return view('post.show',['post'=>$post,"pageTitle"=>$post->title]);

         }
        function create(){
      //  $post=Post::create(
        //    ['title'=>'My find unique post',
          //  'body'=>'This is to test find ',
            //'auther'=>'emily',
            //'published'=> 1
           // ]
        //);
        Post::factory(1000)->create();
        return redirect('/blog');
        }
        function delete(){

            Post::destroy(1);        }
    }