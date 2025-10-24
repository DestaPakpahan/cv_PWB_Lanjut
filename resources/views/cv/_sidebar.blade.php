<div class="bg-[#D6AA9F] text-[#423736] p-6 flex flex-col items-center col-span-1">
  <div class="w-36 h-36 rounded-full overflow-hidden border-4 border-[#423736] mb-4">
    <img src="{{ asset('image/profile.jpg') }}" class="w-full h-full object-cover" alt="Profile">
  </div>

  <h1 class="text-2xl text-center font-bold ">{{ $name }}</h1>
  <p class="text-sm text-[#423736]/80 mb-6">{{ $title }}</p>

  <div class="w-full mb-6">
    <h2 class="bg-[#987185] text-white text-center font-semibold py-1 rounded">CONTACT</h2>
    <ul class="mt-3 space-y-2 text-sm">
      @foreach($contact as $c)
        <li class="flex items-center gap-2"><span>{{ $c['icon'] }}</span> {{ $c['text'] }}</li>
      @endforeach
    </ul>
  </div>

  <div class="w-full mb-6">
    <h2 class="bg-[#987185] text-white text-center font-semibold py-1 rounded">SKILLS</h2>
    <div class="mt-3 space-y-2">
      @foreach($skills as $s)
        <div class="flex flex-col gap-1">
          <div class="flex items-center justify-between text-sm">
            <span>{{ $s['icon'] }} {{ $s['name'] }}</span>
            <span>{{ $s['value'] }}%</span>
          </div>
          <div class="w-full bg-[#F4E2D1] h-2 rounded">
            <div class="bg-[#423736] h-2 rounded" style="width: {{ $s['value'] }}%"></div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <div class="w-full">
    <h2 class="bg-[#987185] text-white text-center font-semibold py-1 rounded">SOFT SKILLS</h2>
    <div class="mt-3 space-y-2">
      @foreach($softskills as $ss)
        <div>
          <div class="flex justify-between text-sm">
            <span>{{ $ss['name'] }}</span>
            <span>{{ $ss['value'] }}%</span>
          </div>
          <div class="w-full bg-[#F4E2D1] h-2 rounded">
            <div class="bg-[#423736] h-2 rounded" style="width: {{ $ss['value'] }}%"></div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
