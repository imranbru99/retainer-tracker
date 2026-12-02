@extends('layouts.app')

@section('title', 'Retainer')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Taipei</p>
        <h1>Retainer</h1>
        <p>Retainer tracks hours used against a monthly retainer and the hours left.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Retainers</a>
        </div>
        <ul><li><strong>Client</strong> — stored on each Retainer Tracker record.</li><li><strong>Month</strong> — stored on each Retainer Tracker record.</li><li><strong>Hours used</strong> — stored on each Retainer Tracker record.</li><li><strong>Hours left</strong> — stored on each Retainer Tracker record.</li></ul>
    </div>
</section>
@endsection
