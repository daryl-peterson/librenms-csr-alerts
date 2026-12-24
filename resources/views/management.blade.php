@extends('layouts.librenmsv1')
@section('title', __('CSR Alerts'))
@section('content')
<div class="container-fluid">
    <div class="panel panel-default" style="max-width:940px;">
        <div class="panel-heading" style="padding:14px 22px;">@include('csr-alerts::navigation')</div>
        <div class="panel-body">
            @if (session('csr_notice'))
                <div class="alert alert-success" role="status">{{ session('csr_notice') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            @yield('outage_body')
        </div>
    </div>
</div>
@endsection
