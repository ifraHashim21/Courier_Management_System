<?php

namespace App\Http\Controllers;

use Excel;
use App\Models\agent;
use App\Models\new_courier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\Exportcourier_agent;


class agentcontrollera extends Controller
{
    public function agent_agentdashboard()
{
    $viewagent1 = agent::all();
    return view('agent_newcourier',compact('viewagent1'));
}


public function insert_courier(Request $courier)
{

    $courier->validate([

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

    $data = new new_courier();
    $data->sender_name  =  $courier->sender_name;
    $data->sender_number =  $courier->sender_number;
    $data->sender_email =  $courier->sender_email;
    $data->receiver_name  =  $courier->receiver_name;
    $data->receiver_number =  $courier->receiver_number;
    $data->receiver_email =  $courier->receiver_email;
    $data->courier =  $courier->courier;
    $data->pick_address =  $courier->paddress;
    $data->deliver_address =  $courier->daddress;
    $data->agent =  $courier->agent;
    $data->message =  $courier->message;
    $data->Track_id = rand();
    $data->save();
    return redirect()->back()->with('Couriermessage','Courier Has Been Created');

}


public function courier_agent()
{
    $cagents = new_courier::where('Status', 'Approved')
                            ->orWhere('Status', 'Dispatched')
                            ->orWhere('Status', 'Shipped')
                            ->orWhere('Status', 'Returned')
                            ->get();

    if (!$cagents) {
        return redirect('courierview')->with('error', 'No approved couriers found.');
    }

    return view('courierview_agent', compact('cagents'));
}


public function bill_agent()
{
    $viewbill = new_courier::where('Status', 'Approved')
                            ->orWhere('Status', 'Dispatched')
                            ->orWhere('Status', 'Shipped')
                            ->orWhere('Status', 'Returned')
                            ->get();
    
    return view('billcourier_agent',compact('viewbill'));
}

public function exportData(Request $request)
{
    // Extract the start and end dates from the request
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');

    // Download the Excel file
    return Excel::download(new Exportcourier_agent($request), 'Agent Bill Report.xlsx');
}


public function count_courieragent()
{

    $totalcourier1 = new_courier::where('Status', 'Approved')
                                ->orWhere('Status', 'Dispatched')
                                ->orWhere('Status', 'Shipped')
                                ->orWhere('Status', 'Returned')
                                ->count();
    return view('agentdashboard',compact('totalcourier1')); 
}

public function edit_courier($id)
{
 
 $agentcourierdata = new_courier::find($id);

 return view ('agent_courierupdate',compact('agentcourierdata'));
}

public function update_courier(request $courierup , $id)
{
    $courierup->validate([
        "status" => "required",
        "total_amount" => "required",
       

    ]);

    
    $courier = new_courier::find($id);
    $courier->Status = $courierup->status;
    $courier->Total_Amount = $courierup->total_amount;
  
    $courier->save();
    return redirect('courierview_agent');

}


public function editAgentProile (){
    // Retrieve the agent ID from the session
$agentId = session('agent_id');

// Query the database to retrieve the agent's data
$agentData = DB::table('agents')->where('id', $agentId)->first();
return view ('agent_updateProfile',compact('agentData'));
}

public function updateAgentProfile(Request $request,$agentId)
{
    // Retrieve the agent ID from the session
    $agentId = session('agent_id');
    $request->validate([
        "fname" => "required" .$agentId,
        "lname" => "required" .$agentId,
        
        "unumber" => "required" .$agentId,
        "upass" => "required" .$agentId,

    ]);


    // Extract the form data
    $fname = $request->input('Fname');
    $lname = $request->input('Lname');
    $number = $request->input('Number');
    $password = $request->input('Password');

    // Update the agent profile in the database
    DB::table('agents')
        ->where('id', $agentId)
        ->update([
            'Fname' => $fname,
            'Lname' => $lname,
            'Number' => $number,
            'password' => $password,
        ]);

    // Send a success message
    return redirect()->back()->with('successmessage', 'Profile updated successfully!');
}


}
