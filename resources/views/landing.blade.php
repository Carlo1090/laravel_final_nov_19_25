@extends('layout')

@section('content')
<div class="text-center py-5">

    <br></br>
    <br></br>
    <br></br>

    <h1 class="fw-bold">Welcome to the Lost & Found Portal</h1>
    <p class="lead"><strong>Report lost things or lost someone you been love the most!</strong></p>
    <p class="lead"><strong>Thank you for everything you taught us and being understandable person i'm grateful</strong></p>
     <p class="lead"><strong>Wish you all the best. You will truly be in our HEART.
Thank you for everything Sir Loyd!</strong></p>
    <a href="{{ route('items.create') }}" class="btn btn-primary btn-lg mt-3">Report an Item</a>
    <a href="{{ route('items.index') }}" class="btn btn-outline-secondary btn-lg mt-3 ms-2">Browse Items</a>
</div>
@endsection
