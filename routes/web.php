<?php
use App\Models\User;
use App\Models\agent;
use App\Models\contact;
use App\Models\new_courier;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\admincontroller;
use App\Http\Controllers\agentcontrollera;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// For display index page
Route::get('/', function () {
    return view('index');
});


// For jetstream multi auth

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        if(Auth::User()->Role == 1)
        {
            $totalcourier = new_courier::count();
            $totalagent = agent::count();
            $totalcontact = contact::count();
            $totalusers = User::count();
            return view('admin_dashboard',compact('totalcourier','totalagent','totalcontact','totalusers'));
          
            
        }
        else{
            $trackId = Auth::User()->tracking_id;
            $agentfororder = agent::all();
            return view('index' , compact('agentfororder','trackId'));
        }
        
    })->name('dashboard');
});


// For contact us form
Route::post('/insertcontact',[usercontroller::class,'insert_contact']);

// For create new agent form
Route::post('/insertagent',[admincontroller::class,'insert_agent']);

// For check agentlogin
Route::get('/agentlogin', function () {
    return view('agent_login');
});

// For agent login form
Route::post('/agentdashboard',[admincontroller::class,'agent_logincheck']);

// For display agent record in admin dashboard
Route::get('/Agents', function () {
    return view('Agents');
});
// For display users record in admin dashboard
Route::get('/veiwuser', function () {
    return view('veiwuser');
});


// For display and delete the agent data in admin dashboard
Route::get('/Agents',[admincontroller::class,'fetch_agent']);
Route::get('/deleteagent/{id}',[admincontroller::class,'agent_delete']);

// For display and delete contactus data in admin dashboard
Route::get('/veiwcontact',[usercontroller::class,'fetech_contact']);
Route::get('/contactdelete/{id}',[usercontroller::class,'contact_delete']);

// For display agents in creating new courier form in admin dashboard
Route::get('newcourier',[admincontroller::class,'agent_view']);

// For create new courier form for admin dashboard
Route::post('/insertcourier',[admincontroller::class,'insert_courier']);

// For display and delete Courier data for admin dashboard
Route::get('veiwcourier',[admincontroller::class,'courier_veiw']);
Route::get('/courierdelete/{id}',[admincontroller::class,'courier_delete']);


// For agent display in order form  for user
Route::get('/',[usercontroller::class,'agentview_index']);

// For  courier order form for user
Route::post('/orderplaced',[usercontroller::class,'order_courier']);


// For display total users in admin dashboard
Route::get('veiwuser',[admincontroller::class,'veiw_user']);

// for update agent in admin dashboard 
Route::get('editagent/{id}',[admincontroller::class,'edit_agent']);

Route::post('updatedata/{id}',[admincontroller::class,'update_agent']);

// For display bill in admin dashboard
Route::get('billcourier_admin',[admincontroller::class,'bill_admin']);

// For new courier in agent dashboard
Route::get('agent_newcourier',[agentcontrollera::class,'agent_agentdashboard']);
Route::post('/insertcourieragent',[agentcontrollera::class,'insert_courier']);

// For Courier update in admin dashboard
Route::get('editcourier/{id}',[admincontroller::class,'edit_courier']);
Route::post('updatecourier/{id}',[admincontroller::class,'update_courier']);

// For report download for admindashboard in excel

Route::get('/export-data', [admincontroller::class, 'exportData']);

// For display couriers in agentdashboard only approved
Route::get('/courierview_agent',[agentcontrollera::class,'courier_agent']);

// For Display bill in agent dashboard
Route::get('/billcourier_agent',[agentcontrollera::class,'bill_agent']);

// For report download for agentdashboard in excel
Route::get('/export-data_agent', [agentcontrollera::class, 'exportData']);

// For Total courier in agent dashboard
Route::get('/agentdashboard', [agentcontrollera::class, 'count_courieragent']);

// For tracking courier detail for user 
Route::post('/search',[usercontroller::class,('searchrecord')]);

// For Courier update in agent dashboard
Route::get('editcourieragent/{id}',[agentcontrollera::class,'edit_courier']);
Route::post('updatecourieragent/{id}',[agentcontrollera::class,'update_courier']);

// For Agent profile update from agent dashboard
Route::get('editagentprofile/{id}',[agentcontrollera::class,'editAgentProile']);
Route::post('agent_update/{id}', [agentcontrollera::class, 'updateAgentProfile']);
