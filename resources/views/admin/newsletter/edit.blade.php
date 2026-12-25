@extends('layout.admin')

@section('title', 'Modifier la campagne - Newsletter')
@section('heading', 'Modifier la campagne')
@section('subtitle', 'Modification du brouillon de newsletter.')

@section('content')
    <div class="admin-card">
        @include('admin.newsletter._form', [
            'campaign' => $campaign,
            'action' => route('admin.newsletter.update', $campaign),
            'method' => 'PUT',
        ])
    </div>
@endsection
