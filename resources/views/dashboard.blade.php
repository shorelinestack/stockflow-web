<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>StockFlow | Inventory</title>
<style>
*{box-sizing:border-box}body{margin:0;font:15px/1.55 system-ui;color:#142d35;background:#f2f6f7}header{background:#103139;color:white}main,nav{width:min(94%,1120px);margin:auto}nav,.row{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}nav{padding:20px 0}nav b{font-size:23px;letter-spacing:-1px}a{color:#81efd4}h1{letter-spacing:-1.6px;font-size:36px}h2{font-size:19px;margin:0 0 14px}.row section{flex:1;min-width:135px}section{background:white;border-radius:15px;padding:22px;border:1px solid #d9e5e5;margin-bottom:20px}strong{display:block;font-size:30px}article{display:grid;grid-template-columns:2fr 1fr;gap:20px}table{width:100%;border-collapse:collapse}th,td{text-align:left;border-bottom:1px solid #e7eded;padding:15px 6px}small{color:#576e74;display:block}label{display:block;font-weight:600}input,select,button{font:inherit;border:1px solid #bed2d3;background:white;padding:10px;border-radius:8px;margin:5px 0 14px;width:100%}button{color:white;background:#006b56;font-weight:bold;cursor:pointer}.low{color:#ad4800}.ok{color:#006b56} @media(max-width:850px){article{display:block}section{padding:12px}td,th{font-size:12px;padding:12px 3px}nav{font-size:12px}}
</style>
<header><nav><b>◈ StockFlow</b> Inventory sandbox <a href="{{env('STOCKFLOW_URL','http://127.0.0.1:8172')}}/docs">API docs ↗</a></nav></header>
<main><h1>Inventory overview</h1>
@if(session('notice'))<p role="status" class="ok">{{session('notice')}}</p>@endif
@if($errors->any())<p role="alert" class="low">{{$errors->first()}}</p>@endif
<div class="row"><section>Products<strong>{{count($items)}}</strong></section>
@foreach(['Newark','Trenton'] as $city)<section>{{$city}} units<strong>{{array_sum(array_column($items,$city))}}</strong></section>@endforeach</div>
<article><section><div class="row"><h2>Stock by location</h2><small>Orange = fewer than 10 units</small></div>
<input type="search" placeholder="Find a product or SKU" aria-label="Search" oninput="for(let row of document.querySelectorAll('tbody tr'))row.hidden=!row.textContent.toLowerCase().includes(this.value.toLowerCase())">
<table><thead><tr><th>Product</th><th>Newark</th><th>Trenton</th></tr></thead><tbody>
@foreach($items as $item)<tr><td><b>{{$item['name']}}</b><small>{{$item['sku']}}</small></td>@foreach(['Newark','Trenton'] as $city)<td class="{{$item[$city]<10?'low':''}}">{{$item[$city]}}</td>@endforeach</tr>@endforeach
</tbody></table></section>
<section><h2>Move stock</h2><form method="post" action="/move">@csrf
<label>Product<select name="sku">@foreach($items as $item)<option value="{{$item['sku']}}">{{$item['name']}}</option>@endforeach</select></label>
<label>Action<select name="action"><option value="transfer">Transfer to other location</option><option value="receive">Receive</option><option value="ship">Ship</option></select></label>
<label>Warehouse (source for transfer)<select name="warehouse"><option>Newark</option><option>Trenton</option></select></label>
<label>Units<input name="quantity" type="number" min="1" max="500" required value="1"></label>
<button>Update inventory</button></form></section></article>
<section><h2>Recent API activity</h2>@forelse($activity as $event)<p>{{$event['sku']}} · {{ucfirst($event['action'])}} {{$event['quantity']}} · {{$event['warehouse']}}</p>@empty No movements yet. Try a transfer above. @endforelse</section></main></html>
