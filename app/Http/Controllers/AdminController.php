<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Http\Requests\AuthRequests;

class AdminController extends Controller
{
    public function index(){
        $bookings=Booking::with([
            'user',
            'room',
        ])->latest()
        ->get();
        return view('admin.index',compact('bookings'));
    }

    public function updateStatus(AuthRequests $request, Booking $bookings){
        $data=$request->validated();
        $bookings->update(['status'=>$data['status']]);
        return back()->with('success','Статус заявки изменён');
    }
    
    
}
