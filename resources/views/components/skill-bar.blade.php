<div class="flex flex-col gap-1">
  <div class="flex justify-between text-sm">
    <span>{{ $label }}</span>
    <span>{{ $value }}%</span>
  </div>
  <div class="w-full bg-[#F4E2D1] h-2 rounded">
    <div class="bg-[#423736] h-2 rounded" style="width: {{ $value }}%"></div>
  </div>
</div>
