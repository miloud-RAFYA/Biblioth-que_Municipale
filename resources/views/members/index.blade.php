@extends('layouts.app')

@section('content')
<h2>Membres</h2>
<a href="{{ route('members.create') }}">➕ Nouveau membre</a>

@foreach($members as $member)
    <p>{{ $member->name }} - {{ $member->email }}
        <a href="{{ route('members.edit', $member) }}">✏️</a>
    </p>
@endforeach
@endsection
