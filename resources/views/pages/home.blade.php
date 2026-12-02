@extends('layouts.app')
@section('title', 'Atlasdesk')
@section('meta_description', 'Shift Manager is the operating desk Atlasdesk uses in London for restaurant work: customers, stock, money, and the people on the kitchen.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Restaurant</p>
<h1>Shift Manager</h1>
<p>Shift Manager is the operating desk Atlasdesk uses in London for restaurant work: customers, stock, money, and the people on the kitchen.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Atlasdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Atlasdesk keeps</h2>
<p class="lede">These six books are the operating record for Shift Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Shift Manager</h3><p>Ticket, Table, Covers, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Shift Manager</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Atlasdesk</h3><p>Money record, Due, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Hourly rate, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Shift Manager</h3><p>Supplier, Last cost, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Atlasdesk</h3><p>Entry, Location, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Atlasdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@shift-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@shift-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
