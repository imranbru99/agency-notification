@extends('layouts.app')
@section('title', 'Velvetfield')
@section('meta_description', 'Velvetfield in Amsterdam: For professional services in Amsterdam, Velvetfield uses Agency Notification instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Professional services</p>
<h1>Agency Notification</h1>
<p>Velvetfield in Amsterdam: For professional services in Amsterdam, Velvetfield uses Agency Notification instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvetfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvetfield keeps</h2>
<p class="lede">These six books are the operating record for Agency Notification. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Agency Notification</h3><p>Matter, Opened, Hours, Matter note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Agency Notification</h3><p>Account, Contact, Owner, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvetfield</h3><p>Payer, Issued, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Role title, Shift, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Agency Notification</h3><p>Item, Pack quantity, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvetfield</h3><p>Owner, Follow up, Closed, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvetfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@agency-notification.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@agency-notification.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
