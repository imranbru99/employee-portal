@extends('layouts.app')
@section('title', 'Civicwest')
@section('meta_description', 'Civicwest in Mumbai: For local business in Mumbai, Civicwest uses Employee Portal instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Local business</p>
<h1>Employee Portal</h1>
<p>Civicwest in Mumbai: For local business in Mumbai, Civicwest uses Employee Portal instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civicwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civicwest keeps</h2>
<p class="lede">These six books are the operating record for Employee Portal. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Employee Portal</h3><p>Job title, Booked for, Due, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Employee Portal</h3><p>Account, Phone, City, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civicwest</h3><p>Money record, Payer, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Person, Role title, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Employee Portal</h3><p>Supplier, Item, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civicwest</h3><p>Entry, Time, Owner, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civicwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@employee-portal.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@employee-portal.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
