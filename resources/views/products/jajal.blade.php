@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Add New Customers</h3>
        <a href="{{ route('customers.index') }}" class="btn btn-primary my-3">Back</a>

        <div class="row">
            <div class="col-md-6">
                <div class="card card-body">
                    <form action="{{ route('customers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex">
                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                            <a href="{{ route('customers.index') }}" class="btn btn-sm btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
