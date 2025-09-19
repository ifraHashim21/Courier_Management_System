<?php

namespace App\Http\Controllers;

use App\Models\agent;
use App\Models\contact;
use App\Models\new_courier;
use Illuminate\Http\Request;

class usercontroller extends Controller
{

public function insert_contact(request $contact)
{
    $contact->validate([

        "contactname" => "required",
        "contactemail" => "required",
        "contactsubject" => "required",
        "contactmessage" => "required",
    ]);
$data = new contact();
$data ->name = $contact->contactname;
$data ->email = $contact->contactemail;
$data ->subject = $contact->contactsubject;
$data ->message = $contact->contactmessage;
$data->save();
return redirect()->back()->with("contactinsert","We Will Get Back To You Shortly.");
}

public function fetech_contact()
{
$contactdata = contact::all();


return view('veiwcontact',compact('contactdata'));

}

public function contact_delete($id)
{

    $delete = contact::destroy($id);
    return redirect()->back();
}

public function order_courier(request $order)
{

    $order->validate([

        "sender_name" => "required",
        "sender_number" => "required",
        "sender_email" => "required",
        "receiver_name" => "required",
        "receiver_number" => "required",
        "receiver_email" => "required",

        "courier" => "required",

        "paddress" => "required",
        "daddress" => "required",
        "agent" => "required",
        "message" => "required",


    ]);
    $trackingId = rand();
    $data = new new_courier();
    $data->sender_name  =  $order->sender_name;
    $data->sender_number =  $order->sender_number;
    $data->sender_email =  $order->sender_email;
    $data->receiver_name  =  $order->receiver_name;
    $data->receiver_number =  $order->receiver_number;
    $data->receiver_email =  $order->receiver_email;
    $data->courier =  $order->courier;
    $data->pick_address =  $order->paddress;
    $data->deliver_address =  $order->daddress;
    $data->agent =  $order->agent;
    $data->message =  $order->message;
    $data->Track_id = $trackingId;
    $data->save();

    return redirect()->back()->with(["ordermessage2" => "Courier placed",
    "track_id" =>  $trackingId
]);


}

public function agentview_index()
{
    $agentfororder = agent::all();
    return view('index',compact('agentfororder'));
}


public function searchrecord(Request $req)
{
    $data = $req->usersearch;
    if ($data != null) {
        $ext = "%" . $data . "%";
        $mydata = new_courier::where("Track_id", $data)->get();

        if (!$mydata->isEmpty()) {
            return view("Trackingcourier",compact("mydata"));
        } else {
            return redirect()->back()->with("Search", "No Record Found");
        }
    } else {
        return redirect()->back()->with("Search", "Please enter a tracking ID to search");
    }
}

}
