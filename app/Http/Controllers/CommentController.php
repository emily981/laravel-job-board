<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController
{
        function index(){
$data=Comment::all();
return view('comment.index',['comments'=>$data,"pageTitle"=>"Blog"]);

        }
      
        function create(){
       // Comment::create(

         //   [   'auther'=>'emily',
           //     'content'=>'this is another test comment',
             //   'post_id'=> 1
            //]
        //);
        Comment::factory(5)->create();
        return redirect('/comments');
        }
    }