{{-- Kategoria uroczystości (CPT offer, taksonomia offer_category) --}}
@extends('layouts.app')

@section('content')
@include('partials.celebrations-list', [
	'title' => single_term_title('', false),
	'text' => term_description(get_queried_object()) ?: '',
	'image' => get_field('offer_category_image', get_queried_object()) ?: [],
])
@endsection
