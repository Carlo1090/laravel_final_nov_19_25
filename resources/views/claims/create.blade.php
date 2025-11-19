@extends('layout')

@section('content')
<h2>Claim: {{ $item->title }}</h2>

<form action="{{ route('claim.store', $item) }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Your Name</label>
        <input name="claimant_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Contact</label>
        <input name="contact" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Proof / Description</label>
        <textarea name="proof_description" class="form-control" rows="4" required></textarea>
    </div>

    <button class="btn btn-success">Submit Claim</button>
</form>
@endsection
