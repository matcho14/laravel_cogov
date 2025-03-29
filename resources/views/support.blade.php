@extends('layouts.master')

@section( 'content' )

<section class="support-main-section">
    <div class="content">
        @foreach($supportHeads as $supportHead)
        <h2>
            {{ app()->getLocale() == 'ar' ? $supportHead->title_ar : $supportHead->title_en }}

        </h2>
        <p>
            {{ app()->getLocale() == 'ar' ? $supportHead->description_ar : $supportHead->description_en }}

        </p>
        <h3>
            {{ app()->getLocale() == 'ar' ? $supportHead->email_info_ar : $supportHead->email_info_en }}

        </h3>
    </div>
    <img src="{{ asset('images/' . $supportHead->image) }}" alt="Introduction Image" class="full-width-image">
    @endforeach
</section>
<!-- end main section -->
@endsection
