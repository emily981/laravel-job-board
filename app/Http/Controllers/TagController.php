<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController
{
        function index(){
$data=Tag::all();
return view('tag.index',['tags'=>$data,"pageTitle"=>"Blog"]);

        }
        
        function create(){
        $tag=Tag::create(
            ['title'=>'css']
           
        );
        return redirect('/tags');
        }
        function testManytoMany(){
            $post2=Post::find(2);
            $post4=Post::find(4);
            $post5=Post::find(5);

            $post2->tags()->attach([1,2]);
            $post4->tags()->attach([1]);
            $post5->tags()->attach([1]);
           return response()->json(([
          'post2'=>$post2->tags,
          'post4'=>$post4->tags,
          'post5'=>$post5->tags
           ]));
        }
        }
        
       
    