@extends('layouts.app')

@section('title', 'Servebench')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Servebench</h1>
        <p>Servebench assigns a person to a rota, the ministry they will cover, and the Sunday they have already said yes to.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Rota</a></div>
        <ul><li><strong>Person</strong> — recorded on each rota row.</li><li><strong>Sunday</strong> — recorded on each rota row.</li><li><strong>Ministry</strong> — recorded on each rota row.</li><li><strong>Said yes</strong> — recorded on each rota row.</li><li><strong>Service time</strong> — recorded on each rota row.</li><li><strong>Backup</strong> — recorded on each rota row.</li><li><strong>Note</strong> — recorded on each rota row.</li></ul>
    </div>
</section>
@endsection
