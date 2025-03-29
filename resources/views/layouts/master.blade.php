<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GORGOV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        @if(App::getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('css/rtl.css') }}">
@endif
</head>
<body>
<!-- nav -->

<div class="top-row">
    Digital Governance and Compliance Co .Ltd
  </div>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="{{ asset('images/logo.png') }}" alt="">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link " aria-current="page" href="{{ route('home') }}">{{ __('headerlinks.home') }}</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('office_locations') }}">{{ __('headerlinks.office_locations') }}</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                {{ __('headerlinks.business') }}
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('introduction') }}">{{ __('headerlinks.introduction') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('our_services') }}">{{ __('headerlinks.our_services') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('our_sources') }}">{{ __('headerlinks.Our_sources') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('support') }}">{{ __('headerlinks.support') }}</a></li>

            </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard.slider.index') }}">{{ __('headerlinks.dashboard') }}</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-globe"></i>
            </a>
            <ul class="dropdown-menu">

                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                <li>
                <a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                    {{ $properties['native'] }}
                </a>
            </li>

        @endforeach
              {{-- <li><a class="dropdown-item" href="#">English</a></li>
              <li><a class="dropdown-item" href="#">العربية</a></li> --}}
            </ul>

          </li>
        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
      </div>
    </div>
  </nav>
 <!-- end nav -->

@yield('content')
<!-- footer -->
<footer class="bg-dark text-white mt-4">
  <div class="container py-4">
    <div class="row">
      <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
        <p class="mb-0"> 2025 All rights reserved.</p>
      </div>
      <div class="col-md-6 text-center text-md-end">
        <a href="#" class="text-white me-3"><i class="bi bi-facebook"></i></a>
        <a href="#" class="text-white me-3"><i class="bi bi-twitter"></i></a>
        <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
        <a href="#" class="text-white"><i class="bi bi-linkedin"></i></a>
      </div>
    </div>
  </div>
</footer>
<!-- end footer -->






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="{{asset('js/main.js')}}"></script>
</body>
</html>
