@extends('layouts.app')
@section('title', 'Riverlane')
@section('meta_description', 'Riverlane keeps Low Stock Alert on one screen so a retail team in Buenos Aires can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Retail</p>
<h1>Low Stock Alert</h1>
<p>Riverlane keeps Low Stock Alert on one screen so a retail team in Buenos Aires can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Riverlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Riverlane keeps</h2>
<p class="lede">These six books are the operating record for Low Stock Alert. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Low Stock Alert</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Low Stock Alert</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverlane</h3><p>Money record, Payer, Due, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Role title, Phone, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Low Stock Alert</h3><p>Supplier, Item, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverlane</h3><p>Entry, Happened, Closed, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Riverlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@low-stock-alert-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@low-stock-alert-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
