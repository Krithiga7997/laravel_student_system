@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
    <div class="card-header bg-success text-white">
        Student Registration
    </div>

    <div class="card-body">
        @if(session('msg'))
            <div class="alert alert-success">
                {{ session('msg') }}
            </div>
        @endif

        <form method="POST">
            @csrf

            <input class="form-control mb-2" name="name" placeholder="Student Name">
            <input class="form-control mb-2" name="register_number" placeholder="Register Number">
            <input class="form-control mb-2" name="email" placeholder="Email">
            <input class="form-control mb-2" name="department" placeholder="Department">
            <input class="form-control mb-2" name="semester" placeholder="Semester">
            <input class="form-control mb-3" type="password" name="password" placeholder="Password">

            <button class="btn btn-success w-100">
                Register
            </button>
        </form>
    </div>
</div>

</div>
</div>
@endsection
