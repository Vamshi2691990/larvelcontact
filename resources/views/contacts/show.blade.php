@extends('layouts.app')

@section('title', 'Contact Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>Contact Details</h3>
                <div>
                    <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-warning btn-sm">Edit</a>
                    <a href="{{ route('contacts.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="150">ID:</th>
                        <td>{{ $contact->id }}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $contact->name }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $contact->phone }}</td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td>{{ $contact->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Updated:</th>
                        <td>{{ $contact->updated_at->format('M d, Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection