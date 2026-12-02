@extends('layouts.app')

@section('title', 'Doctemplate')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Doctemplate</h1>
        <p>Doctemplate is a reusable document: the name, the use, and the current version.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Templates</a>
        </div>
        <ul><li><strong>Template</strong> — stored on each Document Templates record.</li><li><strong>Use</strong> — stored on each Document Templates record.</li><li><strong>Version</strong> — stored on each Document Templates record.</li><li><strong>Current</strong> — stored on each Document Templates record.</li></ul>
    </div>
</section>
@endsection
