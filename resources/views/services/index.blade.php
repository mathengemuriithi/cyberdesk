{{-- # FILE: resources/views/services/index.blade.php --}}
@extends('layouts.app')
@section('content')
<h1>Services</h1><p><a class="btn" href="{{ route('services.create') }}">Add service</a></p>
<div class="card"><table><tr><th>Name</th><th>Price</th><th>Unit</th><th>Category</th><th>Active</th><th></th></tr>
@foreach ($services as $s)
<tr><td>{{ $s->name }}</td><td>{{ $s->default_price }}</td><td>{{ $s->unit }}</td><td>{{ $s->category }}</td><td>{{ $s->is_active ? 'Yes' : 'No' }}</td>
<td><a href="{{ route('services.edit', $s) }}">Edit</a>
<form method="post" action="{{ route('services.destroy', $s) }}" onsubmit="return confirm('Delete this service?')">@csrf @method('DELETE')<button>Delete</button></form></td></tr>
@endforeach</table></div>
@endsection
