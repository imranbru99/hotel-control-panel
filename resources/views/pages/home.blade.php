@extends('layouts.app')
@section('title', 'Elmmill')
@section('meta_description', 'Open Elmmill when the hotel in Casablanca needs Hotel Control Panel handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Hospitality</p>
<h1>Hotel Control Panel</h1>
<p>Open Elmmill when the hotel in Casablanca needs Hotel Control Panel handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Elmmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Elmmill keeps</h2>
<p class="lede">These six books are the operating record for Hotel Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Control Panel</h3><p>Folio, Room, Checked in, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Control Panel</h3><p>Guest, Folio, Nights, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmmill</h3><p>Money record, Due, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Person, Phone, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Control Panel</h3><p>Supplier, Last cost, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmmill</h3><p>Entry, Location, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Elmmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
