{{-- Wszystkie uroczystości: /uroczystosci/ (archiwum CPT offer) --}}
@extends('layouts.app')

@section('content')
@include('partials.celebrations-list', [
	'title' => post_type_archive_title('', false),
	'text' => get_the_post_type_description(),
])
@endsection
