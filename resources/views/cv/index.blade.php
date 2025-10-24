@extends('layouts.app')

@section('content')
  @include('cv._sidebar')

  <div class="col-span-2 bg-[#F4E2D1]/30 p-8 text-[#423736] ">

    <div class="mb-6 ">
      <h2 class="bg-[#E9D587] text-[#423736] font-bold px-3 py-1 inline-block rounded">PROFILE</h2>
      <p class="mt-5 text-m- text-justify leading-relaxed ">{{ $about }}</p>
    </div>

    <div class="mb-6">
      <h2 class="bg-[#E9D587] text-[#423736] font-bold px-3 py-1 inline-block rounded">EDUCATION</h2>
      <ul class="mt-5 space-y-2 text-m">
        @foreach($education as $edu)
          <li class="border-l-4 border-[#987185] pl-3">
            <span class="font-semibold">{{ $edu['year'] }}</span> – {{ $edu['school'] }}
          </li>
        @endforeach
      </ul>
    </div>

    <div class="mb-6">
      <h2 class="bg-[#E9D587] text-[#423736] font-bold px-3 py-1 inline-block rounded">EXPERIENCE</h2>
      <div class="mt-5 space-y-3 text-m">
        @foreach($experiences as $exp)
          <div class="border-l-4 border-[#987185] pl-3">
            <p class="font-semibold">{{ $exp['year'] }} - {{ $exp['title'] }}</p>
            <p class="text-[#423736]/90">{{ $exp['desc'] }}</p>
          </div>
        @endforeach
      </div>
    </div>

  </div>
@endsection
