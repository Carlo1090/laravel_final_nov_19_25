@extends('layout')

@section('content')
<div class="d-flex justify-content-between">
    <h2>{{ $item->title }} <small class="text-muted">({{ $item->status }})</small></h2>
    <div>
        <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
        <form action="{{ route('items.destroy', $item) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
        </form>
    </div>
</div>

<p class="mt-3">{{ $item->description }}</p>
<p><strong>Category:</strong> {{ $item->category->name ?? '-' }}</p>
<p><strong>Location:</strong> {{ $item->location }}</p>
<p><strong>Date Reported:</strong> {{ $item->date_reported }}</p>

<a href="{{ route('claim.create', $item) }}" class="btn btn-success mt-3">Claim this item</a>
@endsection
