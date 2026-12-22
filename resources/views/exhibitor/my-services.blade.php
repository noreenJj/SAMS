@extends('layouts.app')
@section('content')
<div class="container" style="padding: 20px;">
    <h2>My Services / Orders</h2>
    <div class="panel panel-flat">
        <div class="panel-body">
            <p>Additional services ordered will appear here.</p>
            <a href="{{ url('/spaceAllocation/book-services') }}" class="btn btn-primary">Order New Service</a>
        </div>
    </div>
</div>
@endsection