@extends('layout')

@section('content')
<h2>Edit Item</h2>

<form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" class="form-control" value="{{ old('title', $item->title) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4" required>{{ old('description', $item->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control" required>
            <option value="lost" {{ $item->status=='lost' ? 'selected' : '' }}>Lost</option>
            <option value="found" {{ $item->status=='found' ? 'selected' : '' }}>Found</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-control" required>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ $item->category_id==$c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Location Found / Lost</label>
        <input name="location" class="form-control"
               value="{{ old('location', $item->location) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Date Reported</label>
        <input type="date" name="date_reported" class="form-control"
               value="{{ old('date_reported', $item->date_reported) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Image (optional)</label><br>

        @if($item->image)
            <img src="{{ asset('storage/'.$item->image) }}" width="100" class="mb-2">
        @endif

        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
