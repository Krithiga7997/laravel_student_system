@extends('layouts.app')
@section('title','HOD Dashboard')

@section('content')
<div class="card shadow-lg">
    <div class="card-header bg-warning">
        Pending Student Approvals
    </div>

    <div class="card-body">
        <table class="table table-hover">
            <tr>
                <th>Name</th>
                <th>Register No</th>
                <th>Action</th>
            </tr>

            @foreach($students as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->register_number }}</td>
                <td>
                    <form method="POST" action="/hod/approve/{{ $s->id }}">
                        @csrf
                        <button class="btn btn-success btn-sm">
                            Approve
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
