@extends('layouts.app')
@section('title', 'Summitroom')
@section('meta_description', 'For education in Taipei, Summitroom uses School Compliance instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Taipei · Education</p>
<h1>School Compliance</h1>
<p>For education in Taipei, Summitroom uses School Compliance instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Summitroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Summitroom keeps</h2>
<p class="lede">These six books are the operating record for School Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>School Compliance</h3><p>Control, Rule reference, Next due, Passed</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · School Compliance</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summitroom</h3><p>Currency, Approved, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Taipei</h3><p>Phone, Active, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · School Compliance</h3><p>Supplier contact, Tax number, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summitroom</h3><p>Owner, Follow up, What happened, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Summitroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@school-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@school-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
