@extends('layouts.app')
@section('title', 'Low Stock Alert')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Riverlane keeps Low Stock Alert on one screen so a retail team in Buenos Aires can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Low Stock Alert</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Low Stock Alert</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverlane</h3><p>Money record, Payer, Due, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Role title, Phone, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Low Stock Alert</h3><p>Supplier, Item, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverlane</h3><p>Entry, Happened, Closed, Severity</p></div></a></div>
</div></section>
@endsection
