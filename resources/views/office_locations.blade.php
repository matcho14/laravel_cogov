@extends('layouts.master')

@section('content')
<section class="office-locations-main-section">
    <div class="content">
        @foreach($locationsHeads as $locationHead)

        <h2>
            {{ app()->getLocale() == 'ar' ? $locationHead->title_ar : $locationHead->title_en }}
        </h2>
        <p>
            {{ app()->getLocale() == 'ar' ? $locationHead->description_ar : $locationHead->description_en }}
        </p>
    </div>
    <img src="{{ asset('images/' . $locationHead->image) }}" alt="Image Description" class="full-width-image">
    @endforeach
</section>
<!-- locations -->
<div class="container offices mt-4">
    <h2>
        @if(app()->getLocale() == 'ar')
            مواقعنا
        @else
            Our Locations
        @endif
    </h2>
    <div class="row">
        @foreach($locationsbodies as $locationsbodie)
        <div class="col-md-4">
        <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"> {{ app()->getLocale() == 'ar' ? $locationsbodie->office_name_ar : $locationsbodie->office_name_en }}</h5>
                    <p class="card-text">{{ app()->getLocale() == 'ar' ? $locationsbodie->address_ar : $locationsbodie->address_en }}</p>
                    <p class="card-text">{{ $locationsbodie->phone }}</p>
                    <p class="card-text">{{ $locationsbodie->email }}</p>
                </div>
        </div>
        </div>
        @endforeach
        {{-- <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Office Name</h5>
                    <p class="card-text">Address: 123 Main St, City</p>
                    <p class="card-text">Phone: (123) 456-7890</p>
                    <p class="card-text">Email: office@example.com</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Office Name</h5>
                    <p class="card-text">Address: 123 Main St, City</p>
                    <p class="card-text">Phone: (123) 456-7890</p>
                    <p class="card-text">Email: office@example.com</p>
                </div>
            </div>
        </div> --}}
        <!-- reapeat this for more offices -->
    </div>
</div>
<!-- end locations -->
@endsection
