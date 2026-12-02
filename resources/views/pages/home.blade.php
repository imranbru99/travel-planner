@extends('layouts.app')

@section('title', 'Tripcard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Tripcard</h1>
        <p>Tripcard is a trip with a start, an end, a base city, and the one booking you still need.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Trips</a>
        </div>
        <ul><li><strong>Trip</strong> — stored on each Travel Planner record.</li><li><strong>Start</strong> — stored on each Travel Planner record.</li><li><strong>End</strong> — stored on each Travel Planner record.</li><li><strong>Base</strong> — stored on each Travel Planner record.</li><li><strong>Still need</strong> — stored on each Travel Planner record.</li></ul>
    </div>
</section>
@endsection
