@extends('layouts.main')
@section('content')
    <!-- about me section start -->
    <div>
        <div class="lg:rounded-2xl bg-white dark:bg-[#111111]">
            <div class="pt-12 md:py-12 px-2 sm:px-5 md:px-10 lg:px-14">
                <!-- about page title -->
                <h2 class="after-effect after:left-52">Sobre mi</h2>
                <!-- personal info for mobile devices start -->
                <div class="lg:hidden">
                    <div
                        class="w-full mb-6 lg:mb-0 mx-auto relative bg-white text-center dark:bg-[#111111] px-6 rounded-[20px] mt-[180px] md:mt-[220px] lg:mt-0">
                        <!-- profile image  -->
                        <img src="{{ $profile && $profile->photo_path ? asset('storage/' . $profile->photo_path) : asset('images/LOGO.jpg') }}"
                            class="w-[240px] absolute left-[50%] transform -translate-x-[50%] h-[240px] drop-shadow-xl mx-auto rounded-[20px] -mt-[140px]"
                            alt="Foto de perfil" />
                        <div class="pt-[100px] pb-8">
                            <h2 class="mt-6 mb-1 text-[26px] font-semibold dark:text-white">
                                {{ $profile ? $profile->full_name : 'Tu Nombre' }}
                            </h2>
                            <h3 class="mb-4 text-[#7B7B7B] inline-block dark:bg-[#1D1D1D] px-5 py-1.5 rounded-lg dark:text-[#A6A6A6]">
                                {{ $profile->title ?? 'Título Profesional' }}
                            </h3>

                            <div class="flex justify-center space-x-3">
                                @if($profile && $profile->facebook_url)
                                <a href="{{ $profile->facebook_url }}" target="_blank" rel="noopener noreferrer">
                                    <span class="socialbtn text-[#1773EA]"><i class="fa-brands fa-facebook-f"></i></span>
                                </a>
                                @endif
                                @if($profile && $profile->twitter_url)
                                <a href="{{ $profile->twitter_url }}" target="_blank" rel="noopener noreferrer">
                                    <span class="socialbtn text-[#1C9CEA]"><i class="fa-brands fa-twitter"></i></span>
                                </a>
                                @endif
                                @if($profile && $profile->instagram_url)
                                <a href="{{ $profile->instagram_url }}" target="_blank" rel="noopener noreferrer">
                                    <span class="socialbtn text-[#e14a84]"><i class="fa-brands fa-instagram"></i></span>
                                </a>
                                @endif
                                @if($profile && $profile->linkedin_url)
                                <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer">
                                    <span class="socialbtn text-[#0072b1]"><i class="fa-brands fa-linkedin-in"></i></span>
                                </a>
                                @endif
                                @if($profile && $profile->github_url)
                                <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer">
                                    <span class="socialbtn"><i class="fa-brands fa-github"></i></span>
                                </a>
                                @endif
                                @if($profile && $profile->youtube_url)
                                <a href="{{ $profile->youtube_url }}" target="_blank" rel="noopener noreferrer">
                                    <span class="socialbtn text-[#FF0000]"><i class="fa-brands fa-youtube"></i></span>
                                </a>
                                @endif
                            </div>

                            <!-- personal info start -->
                            <div class="p-7 rounded-2xl mt-7 bg-[#F3F6F6] dark:bg-[#1D1D1D]">
                                <div class="flex border-b border-[#E3E3E3] dark:border-[#3D3A3A] pb-2.5">
                                    <span class="socialbtn bg-white dark:bg-black text-[#E93B81] shadow-md">
                                        <i class="fa-solid fa-mobile-screen-button"></i>
                                    </span>
                                    <div class="text-left ml-2.5">
                                        <p class="text-xs text-[#44566C] dark:text-[#A6A6A6]"> Teléfono </p>
                                        <p class="dark:text-white">{{ $profile->phone ?? '—' }}</p>
                                    </div>
                                </div>
                                <div class="flex border-b border-[#E3E3E3] dark:border-[#3D3A3A] py-2.5">
                                    <span class="socialbtn bg-white dark:bg-black text-[#6AB5B9] shadow-md">
                                        <i class="fa-solid fa-envelope-open-text"></i>
                                    </span>
                                    <div class="text-left ml-2.5">
                                        <p class="text-xs text-[#44566C] dark:text-[#A6A6A6]"> Email </p>
                                        <p class="dark:text-white">{{ $profile->email ?? '—' }}</p>
                                    </div>
                                </div>
                                <div class="flex border-b border-[#E3E3E3] dark:border-[#3D3A3A] py-2.5">
                                    <span class="socialbtn bg-white dark:bg-black text-[#FD7590] shadow-md">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </span>
                                    <div class="text-left ml-2.5">
                                        <p class="text-xs text-[#44566C] dark:text-[#A6A6A6]"> Dirección </p>
                                        <p class="dark:text-white">{{ $profile->address ?? '—' }}</p>
                                    </div>
                                </div>
                                <div class="flex py-2.5">
                                    <span class="socialbtn bg-white dark:bg-black text-[#C17CEB] shadow-md">
                                        <i class="fa-solid fa-calendar-days"></i>
                                    </span>
                                    <div class="text-left ml-2.5">
                                        <p class="text-xs text-[#44566C] dark:text-[#A6A6A6]"> Año de nacimiento </p>
                                        <p class="dark:text-white">{{ $profile ? $profile->formatted_birth_date : '—' }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- personal info end -->

                            <!-- download button -->
                            @if($profile && $profile->cv_path)
                            <a href="{{ asset('storage/' . $profile->cv_path) }}" download
                               class="dowanload-btn" style="display:inline-flex;align-items:center;text-decoration:none;">
                                <img class="mr-3" src="{{asset('images/icons/dowanload.png')}}" alt="icon" /> Descargar CV
                            </a>
                            @else
                            <button class="dowanload-btn" disabled style="opacity:.5;cursor:not-allowed;">
                                <img class="mr-3" src="{{asset('images/icons/dowanload.png')}}" alt="icon" /> Descargar CV
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- personal info for mobile devices end -->

                <div class="lg:grid grid-cols-12 md:gap-10 pt-4 md:pt-[30px] items-center hidden">
                    <div class="col-span-12 space-y-2.5">
                        <div class="lg:mr-16">
                            @if($profile && $profile->bio)
                                @php $paragraphs = array_filter(array_map('trim', explode("\n", $profile->bio))); @endphp
                                @foreach($paragraphs as $paragraph)
                                    <p class="text-[#44566c] dark:text-color-910 leading-7 mt-2.5">{{ $paragraph }}</p>
                                @endforeach
                            @else
                                <p class="text-[#44566c] dark:text-color-910 leading-7">
                                    Configura tu perfil desde el panel de administración para mostrar tu biografía aquí.
                                </p>
                            @endif
                        </div>
                        <div></div>
                    </div>
                </div>

            </div>

            <!-- what i do section start -->
            <div class="pb-12 px-2 sm:px-5 md:px-10 lg:px-14">
                <h3 class="text-[35px] dark:text-white font-bold font-robotoSlab pb-5"> ¿Qué hago? </h3>

                @if($services->isNotEmpty())
                @php
                    $bgColors = ['bg-[#fcf4ff]','bg-[#fefaf0]','bg-[#fcf4ff]','bg-[#fff4f4]','bg-[#fff0f8]','bg-[#f3faff]'];
                @endphp
                <div class="grid gap-8 grid-cols-1 md:grid-cols-2 xl:grid-cols-2">
                    @foreach($services as $index => $service)
                    <div class="about-box {{ $bgColors[$index % count($bgColors)] }} dark:bg-transparent">
                        <span style="font-size:36px; color:#6c63ff; display:block; margin-bottom:6px;">
                            <i class="{{ $service->icon }}"></i>
                        </span>
                        <div class="space-y-2">
                            <h3 class="dark:text-white text-[22px] font-semibold"> {{ $service->title }} </h3>
                            <p class="leading-8 text-gray-lite dark:text-[#A6A6A6]">{{ $service->description }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-lite dark:text-[#A6A6A6]">
                    No hay servicios configurados todavía.
                    <a href="{{ route('admin.dashboard') }}" class="text-[#6c63ff]">Ir al panel admin →</a>
                </p>
                @endif
            </div>

            <!-- clients/slider section -->
            <div class="px-2 sm:px-5 md:px-10 lg:px-14">
                <div class="bg-[#F8FBFB] dark:bg-[#0D0D0D] max-w-full h-auto py-10 rounded-xl">
                    <h3 class="text-center dark:text-white text-6xl mb-3 font-semibold"> Clientes </h3>
                    <!-- slider and slider items -->
                    <div class="slickOne text-center px-2 pt-8">
                        <div><img class="overflow-hidden brand-img" src="{{asset('images/slider/brand.png')}}"  alt="brand icon" /></div>
                        <div><img class="overflow-hidden brand-img" src="{{asset('images/slider/brand1.png')}}" alt="brand icon" /></div>
                        <div><img class="overflow-hidden brand-img" src="{{asset('images/slider/brand2.png')}}" alt="brand icon" /></div>
                        <div><img class="overflow-hidden brand-img" src="{{asset('images/slider/brand3.png')}}" alt="brand icon" /></div>
                        <div><img class="overflow-hidden brand-img" src="{{asset('images/slider/brand4.png')}}" alt="brand icon" /></div>
                        <div><img class="overflow-hidden brand-img" src="{{asset('images/slider/brand1.png')}}" alt="brand icon" /></div>
                        <div><img class="overflow-hidden brand-img" src="{{asset('images/slider/brand1.png')}}" alt="brand icon" /></div>
                    </div>
                    <!-- slider and slider items end -->
                </div>
            </div>

            <!-- footer start -->
            <footer class="overflow-hidden rounded-b-2xl" style="background: transparent">
                <p class="text-center py-6 text-gray-lite dark:text-color-910">
                    @if($profile && $profile->footer_text)
                        {!! nl2br(e($profile->footer_text)) !!}
                    @else
                        © {{ date('Y') }} Todos los derechos reservados.
                    @endif
                </p>
            </footer>
            <!-- footer section end -->
        </div>
    </div>
    <!-- about me section end -->
@endsection