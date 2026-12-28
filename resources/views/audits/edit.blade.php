@extends('layouts.app')
@section('title','Edit Website Audit')
@section('content')
@include('audits.form')
@endsection
@push('scripts')
<script src="{{ asset('js/audit-survey.js') }}"></script>
@endpush