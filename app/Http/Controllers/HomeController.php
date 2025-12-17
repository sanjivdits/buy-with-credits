<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseHistory;
use App\Models\User;
use View;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $userId  = Auth::user()->id;
        $history = PurchaseHistory::where('user_id',$userId)->get();
        return View::make('home')->with('history', $history);
        //return view('home',$history);
    }

    public function buy_cookies(Request $request)
    {
        try {
            $input= $request->all();
            $userId  = Auth::user()->id;
            $credits  = Auth::user()->wallet;
            if ($credits < $input['cookies']) {
                return \Redirect::back()->withErrors(['Sorry, you don\'t have enough credits.']);
            } else {
                $purchase['user_id']=$userId;
                $purchase['cookies']=$input['cookies'];
                $history = PurchaseHistory::create($purchase);
                if($history->id){
                    User::where('id',$userId)->update(['wallet'=>$credits-$input['cookies']]);
                    return \Redirect::back()->withSuccess('Cookies purchased succesfully');

                }else{
                    return \Redirect::back()->withErrors('Internal error, please try again later');
                }

            }
        } catch (\Exception $e) {
            return \Redirect::back()->withErrors(['Internal error, please try again later']);
        }
    }

    public function createHistory($data){


    }

}
