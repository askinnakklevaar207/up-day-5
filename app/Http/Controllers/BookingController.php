<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequests;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(){
        $rooms=Room::all();
        return view("bookings.create",compact("rooms"));
    }

    public function store(BookingRequests $request){
        $data=$request->validated();
        Booking::create([
            "user_id"=>Auth::id(),
            "room_id"=> $data["room_id"],
            "start_datetime"=> $data["start_datetime"],
            "payment_method"=> $data["payment_method"],
            "status"=>"new",
        ]);
        return redirect()->route("dashboard")->with("success","Заявка успешно отправлена на согласование!");
    }
    
    
}
