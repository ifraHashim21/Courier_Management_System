<?php

  namespace App\Exports;
  use DB;
  use Illuminate\Http\Request;
  use Maatwebsite\Excel\Concerns\FromCollection;
  use Maatwebsite\Excel\Concerns\WithHeadings;
  use App\Models\new_courier;


class Exportcourier_agent implements FromCollection, WithHeadings {

    private
 
    $request;
    
    public
 
function
 
__construct(Request $request)
    {
        $this->request = $request;
    }


   public function headings(): array {




    // according to users table




    return [

        "Id",

        "Sender Name",

        "Sender Number",

        "Receiver Name",

        "Receiver Number",

        "Pickup Address",

        "Deliver Address",

        "Total Amount",

        "Status",
        
        "Created Date"

       ];

    }





public function collection()
    {
        $startDate = $this->request->input('start_date');
    $endDate = $this->request->input('end_date');
    $selectedColumns = ['id','sender_name', 'sender_number', 'receiver_name', 'receiver_number', 'pick_address', 'deliver_address','Total_Amount','Status','created_at'];
        $courierData = DB::table('new_couriers')
                        ->select($selectedColumns)
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->where('Status', 'approved')
                        ->orWhere('Status', 'Dispatched')
                        ->orWhere('Status', 'Shipped')
                        ->orWhere('Status', 'Returned')
                        ->get();

        return $courierData;
    }

}