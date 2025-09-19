<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\agent;
use App\Models\contact;
use App\Models\new_courier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use DomPDF;
use Excel;

use App\Exports\Exportcourier;


class admincontroller extends Controller
{
    public function insert_agent(Request $agentd)
    {
        $agentd->validate([
            "fname" => "required",
            "lname" => "required",
            "uemail" => "required",
            "unumber" => "required",
            "upass" => "required",

        ]);




        $agent = new agent();
        $agent->Fname = $agentd->fname;
        $agent->Lname = $agentd->lname;
        $agent->Email = $agentd->uemail;
        $agent->Number = $agentd->unumber;
        $agent->Password =($agentd->upass);
        $agent->save();
        return redirect()->back();
    }


public function agent_logincheck(Request $login)
{
    $totalcourier1 = new_courier::where('Status', 'Approved')
                                ->orWhere('Status', 'Dispatched')
                                ->orWhere('Status', 'Shipped')
                                ->orWhere('Status', 'Returned')
                                ->count();
    $agent_value = new agent();
    $email = $login->email;
    $password = $login->pass;
    $loginccheck = DB::table('agents')->where(["Email" => $email, "Password" => $password])->first();

    if ($loginccheck) {
        session()->put('agent_id', $loginccheck->id);
        return view('agentdashboard', compact('totalcourier1'));
    } else {
        return redirect()->back()->with('loginmessage', 'invalid email and Password');
    }
}


public function fetch_agent()
{
    $agentdata = agent::all();
    return view('Agents',compact('agentdata'));

}

public function agent_delete($id)
{

    $delete = agent::destroy($id);
    return redirect()->back();
}

public function agent_view()
{
    $viewagent = agent::all();
    return view('newcourier',compact('viewagent'));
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

public function courier_veiw()
{
    $viewcourier = new_courier::all();
    return view('veiwcourier',compact('viewcourier'));
}


public function courier_delete($id)
{

    $delete = new_courier::destroy($id);
    return redirect()->back();
}


public function veiw_user()
{
    $users = User::all();
    return view('veiwuser',compact('users'));
}

public function count_courier()
{
    $totalcourier = new_courier::count();
    $totalagent = agent::count();
    $totalcontact = contact::count();
    $totalusers = User::count();
    return view('admin_dashboard',compact('totalcourier','totalagent','totalcontact','totalusers'));
}


public function edit_agent($id)
{
 
 $agentdata = agent::find($id);

 return view ('editagent',compact('agentdata'));
}


public function update_agent(request $agentd , $id)
{
    $agentd->validate([
        "fname" => "required",
        "lname" => "required",
        
        "unumber" => "required",
        "upass" => "required",

    ]);


    $agent = agent::find($id);
    $agent->Fname = $agentd->fname;
    $agent->Lname = $agentd->lname;
    $agent->Number = $agentd->unumber;
    $agent->Password = $agentd->upass;
    $agent->save();
    return redirect('Agents');

}
public function bill_admin()
{
    
    $viewbill = new_courier::all();
   
    return view('billcourier_admin',compact('viewbill'));
}


public function edit_courier($id)
{
 
 $courierdata = new_courier::find($id);

 return view ('update_courier',compact('courierdata'));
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
    return redirect('veiwcourier');

}

public function exportData(Request $request)
{
    // Extract the start and end dates from the request
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');

    // Download the Excel file
    return Excel::download(new Exportcourier($request), 'Bill Report.xlsx');
}

}