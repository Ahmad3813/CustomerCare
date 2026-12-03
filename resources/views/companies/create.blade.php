@extends('layouts.app')
@section('title', 'New Company')
@section('content')
<div class="dashboard-content"><div class="dashboard-banner"><div class="banner-text"><h1 class="banner-title">New Company</h1><p class="banner-subtitle">Add a company.</p></div><a href="{{ route('companies.index') }}" class="btn btn-secondary">← Back</a></div><div class="stat-card" style="max-width:560px"><form method="POST" action="{{ route('companies.store') }}">@csrf @include('companies.form')<div class="form-actions"><button class="btn btn-primary">Create Company</button><a class="btn btn-secondary" href="{{ route('companies.index') }}">Cancel</a></div></form></div></div>
@endsection
