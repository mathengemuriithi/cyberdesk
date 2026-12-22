{{-- # FILE: resources/views/services/form.blade.php --}}
@extends('layouts.app')
@section('content')
<form class="card" method="post" action="{{ $service->exists ? route('services.update', $service) : route('services.store') }}">
@csrf @if ($service->exists) @method('PUT') @endif
<label>Name<input class="in" name="name" value="{{ old('name', $service->name) }}" required></label>
<label>Price (KES)<input class="in" type="number" step="0.01" min="0" name="default_price" value="{{ old('default_price', $service->default_price) }}" required></label>
@foreach (['unit' => ['page', 'copy', 'hour', 'job'], 'category' => ['print', 'scan', 'type', 'internet', 'other']] as $field => $options)
<label>{{ ucfirst($field) }}<select class="in" name="{{ $field }}">
@foreach ($options as $o)<option @selected(old($field, $service->$field) === $o)>{{ $o }}</option>@endforeach
</select></label>
@endforeach
<p><label><input type="checkbox" name="is_active" value="1" @checked($service->is_active)> Active</label></p>
<button class="btn">Save</button></form>
@endsection
