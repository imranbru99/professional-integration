@extends('layouts.app')
@section('title', 'Junipergate')
@section('meta_description', 'Professional Integration at Junipergate is how a Taipei office opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Taipei · Professional services</p>
<h1>Professional Integration</h1>
<p>Professional Integration at Junipergate is how a Taipei office opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Junipergate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Junipergate keeps</h2>
<p class="lede">These six books are the operating record for Professional Integration. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Integration</h3><p>Matter, Opened, Hours, Fee</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Integration</h3><p>Account, Contact, Reference, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Junipergate</h3><p>Payer, Issued, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Taipei</h3><p>Role title, Shift, Hourly rate, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Integration</h3><p>Item, Supplier SKU, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Junipergate</h3><p>Next step, Happened, Time, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Junipergate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-integration.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-integration.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
