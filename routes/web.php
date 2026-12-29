<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

function inventoryApi(){
    return Http::acceptJson()->timeout(5)->baseUrl(env('STOCKFLOW_URL','http://127.0.0.1:8172'));
}
Route::get('/',function(){
    try {
        $result=inventoryApi()->get('/inventory');
        if ($result->ok()) return view('dashboard',$result->json());
    } catch(\Illuminate\Http\Client\ConnectionException $error) {}
    return response('Start the Python API and refresh.',503);
});
Route::post('/move',function(Request $request){
    $data=$request->validate(['sku'=>'required|string|max:24','warehouse'=>'in:Newark,Trenton|required','action'=>'required|in:ship,transfer,receive','quantity'=>'required|integer|min:1|max:500']);
    $data['quantity']=(int)$data['quantity'];
    try {
        $response=inventoryApi()->post('/movements',$data);
        if ($response->created()) return redirect('/')->with('notice','Inventory updated · '.$data['sku']);
        return back()->withErrors(['stock'=>$response->status()===409?'Insufficient stock at this warehouse.':'Check product and quantity.']);
    } catch(\Illuminate\Http\Client\ConnectionException $error) {
        return back()->withErrors(['stock'=>'Check activity before retrying.']);
    }
});
