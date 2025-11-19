@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Items</h2>
    <a href="{{ route('items.create') }}" class="btn btn-success">Report Item</a>
</div>

<div class="row">
    @foreach($items as $item)
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $item->title }} <small class="text-muted">({{ $item->status }})</small></h5>
                    <p class="card-text">{{ Str::limit($item->description, 120) }}</p>
                    <p class="mb-1"><strong>Category:</strong> {{ $item->category->name ?? '-' }}</p>
                    <p class="mb-1"><strong>Location:</strong> {{ $item->location }}</p>
                    <a href="{{ route('items.show', $item) }}" class="btn btn-primary btn-sm">View</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-3">
    {{ $items->links() }}
</div>
@endsection
