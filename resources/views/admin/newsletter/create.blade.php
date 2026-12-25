@extends('layout.admin')

@section('title', 'Nouvelle campagne - Newsletter')
@section('heading', 'Nouvelle campagne')
@section('subtitle', 'Rédaction d’une nouvelle campagne de newsletter.')

@section('content')
    <div class="admin-card">
        @include('admin.newsletter._form', [
            'campaign' => null,
            'action' => route('admin.newsletter.store'),
            'method' => 'POST',
        ])
    </div>
@endsection
