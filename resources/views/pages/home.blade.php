@extends('layouts.app')
@section('title', 'Amberlane')
@section('meta_description', 'Open Amberlane when the shop in London needs Daily Sales Report handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Retail</p>
<h1>Daily Sales Report</h1>
<p>Open Amberlane when the shop in London needs Daily Sales Report handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Amberlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Amberlane keeps</h2>
<p class="lede">These six books are the operating record for Daily Sales Report. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Daily Sales Report</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Daily Sales Report</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberlane</h3><p>Money record, Payer, Due, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Role title, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Daily Sales Report</h3><p>Supplier, Item, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberlane</h3><p>Entry, Happened, Closed, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Amberlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@daily-sales-report.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@daily-sales-report.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
