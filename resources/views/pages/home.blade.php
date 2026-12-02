@extends('layouts.app')

@section('title', 'Books')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Books</h1>
        <p>Books is a month pulse: cash, unpaid, and the question the accountant should answer.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Books</a>
        </div>
        <ul><li><strong>Month</strong> — stored on each Accounting Dashboard record.</li><li><strong>Cash</strong> — stored on each Accounting Dashboard record.</li><li><strong>Unpaid</strong> — stored on each Accounting Dashboard record.</li><li><strong>Question</strong> — stored on each Accounting Dashboard record.</li></ul>
    </div>
</section>
@endsection
