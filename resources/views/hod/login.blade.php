@extends('layouts.app')
@section('title','HOD Login')

@section('content')
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow-lg">
    <div class="card-header bg-dark text-white text-center">
        <h5>HOD Login</h5>
    </div>

    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST">
            @csrf
            <input class="form-control mb-3" name="email" placeholder="Email">
            <input class="form-control mb-3" type="password" name="password" placeholder="Password">
            <button class="btn btn-dark w-100">Login</button>
        </form>
    </div>
</div>

</div>
</div>
@endsection
