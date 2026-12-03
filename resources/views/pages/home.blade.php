@extends('layouts.app')
@section('title', 'Cedarforge')
@section('meta_description', 'Cedarforge keeps Tool Management on one screen so a manufacturing team in Rome can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Rome · Manufacturing</p>
<h1>Tool Management</h1>
<p>Cedarforge keeps Tool Management on one screen so a manufacturing team in Rome can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cedarforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cedarforge keeps</h2>
<p class="lede">These six books are the operating record for Tool Management. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Tool Management</h3><p>Work order, Batch, Good quantity, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Tool Management</h3><p>Account, Contact, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedarforge</h3><p>Payer, Issued, Reference, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Rome</h3><p>Role title, Hourly rate, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Tool Management</h3><p>Item, Pack quantity, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedarforge</h3><p>Owner, What happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cedarforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@tool-management.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@tool-management.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
