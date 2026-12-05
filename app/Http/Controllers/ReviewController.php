<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequests;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(ReviewRequests $request){
        $data=$request->validated();
        Review::create([
            "user_id"=>$data["user_id"],
            "room_id"=>$data["room_id"],
            "rating"=>$data["rating"],
            "comment"=>$data["comment"],
        ]);
        return  back()->with("success","Ваш отзыв оставлен");
    }
    
}
