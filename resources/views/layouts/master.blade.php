<!DOCTYPE html>
<html lang="en" @if (Route::currentRouteName() == 'rtl_layout') dir="rtl" @endif>

<head>
    @include('layouts.head')
    @include('layouts.css')
</head>

@switch(Route::currentRouteName())
    @case('layout_dark')

        <body class="dark-only">
        @break

        @case('box_layout')
        <body class="box-layout">
        @break

        @case('rtl_layout')
        <body class="rtl">
        @break

        @default
            <body>
        @endswitch

        {{-- @if (Route::current()->getName() != 'layout_dark' && Route::current()->getName() != 'box_layout')
            <!-- loader starts-->
            <div class="loader-wrapper">
                <div class="loader">
                    <div class="loader4"></div>
                </div>
            </div>
            <!-- loader ends-->
        @endif --}}

        <!-- tap on top starts-->
        <div class="tap-top"><i data-feather="chevrons-up"></i></div>
        <!-- tap on tap ends-->

        <!-- page-wrapper Start-->
        <div class="page-wrapper compact-wrapper" id="pageWrapper">

            @include('layouts.header')

            <!-- Page Body Start-->
            <div @if(Route::currentRouteName()== 'footer_fixed') class="page-body-wrapper horizontal-menu starter-kit-fix" @else class="page-body-wrapper horizontal-menu" @endif>

                @include('layouts.sidebar')

                <div class="page-body">
                    <div class="container-fluid">
                        <div class="page-title">
                            <div class="row none">
                                <div class="col-6">
                                    @yield('breadcrumb-title')
                                </div>
                                <div class="col-6">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('layout_light') }}">
                                                <svg class="stroke-icon">
                                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-home') }}">
                                                    </use>
                                                </svg></a></li>
                                        @yield('breadcrumb-items')
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    @yield('main_content')
                </div>

                @include('layouts.footer')

            </div>
        </div>
        <!-- page-wrapper Ends-->
        @include('layouts.script')
    </body>

</html>
