@extends('layouts.app')
@section('title','My Subjects')

@section('content')
<div class="card shadow-lg">
    <div class="card-header bg-success text-white">
        My Subjects
    </div>

    <div class="card-body">
        <table class="table table-striped">
            <tr>
                <th>#</th>
                <th>Subject Name</th>
            </tr>

            @foreach($subjects as $index => $sub)
            <tr>
                <td>{{ $index+1 }}</td>
                <td>{{ $sub->subject_name }}</td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
