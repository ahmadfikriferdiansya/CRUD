<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gymove - Workout Plan</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body>
  <x-app-layout>
    <div class="flex min-h-screen bg-[#F8F9FD]" x-data="{ sidebarOpen: true }">

      <div class="flex-1 p-8 transition-all duration-500">
        <div class="flex justify-between items-center mb-10 animate__animated animate__fadeInDown">
          <h2 class="text-3xl font-bold text-[#2D3142]">Workout Plan</h2>
          <div class="flex items-center gap-6">
            <div class="relative">
              <input type="text" placeholder="Find something here..." class="pl-12 pr-4 py-3 bg-white border-none shadow-sm rounded-2xl w-80 focus:ring-2 focus:ring-indigo-500 transition-all">
              <svg class="w-5 h-5 absolute left-4 top-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
            <div class="flex gap-3">
              <button class="p-3 bg-white rounded-xl shadow-sm hover:bg-gray-50 transition"><i class="far fa-bell"></i></button>
              <div class="flex items-center gap-3 bg-white p-1 pr-4 rounded-2xl shadow-sm border border-gray-100">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" class="w-10 h-10 rounded-xl object-cover">
                <span class="font-bold text-sm text-gray-700">{{ auth()->user()->name }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-12 gap-8">
          <div class="col-span-8 space-y-6">
            <div class="flex justify-between items-center">
              <h3 class="text-xl font-bold">Plan List</h3>
              <div class="flex bg-gray-200 p-1 rounded-xl gap-1">
                <button class="px-4 py-2 bg-white rounded-lg shadow-sm text-sm font-bold">All</button>
                <button class="px-4 py-2 rounded-lg text-sm font-medium text-gray-500">Unfinished</button>
              </div>
            </div>

            @foreach($workouts as $w)
            <div class="group bg-white p-5 rounded-[32px] shadow-sm hover:shadow-xl hover:scale-[1.02] transition-all duration-500 flex items-center justify-between border-2 border-transparent hover:border-indigo-100 cursor-pointer animate__animated animate__fadeInUp" style="animation-delay: {{ $loop->index * 0.1 }}s">
              <div class="flex items-center gap-6">
                <div class="text-center bg-indigo-50 px-4 py-2 rounded-2xl">
                  <span class="block text-indigo-600 font-bold text-xl">{{ date('d', strtotime($w->workout_date)) }}</span>
                  <span class="text-[10px] uppercase font-black text-indigo-300">{{ date('D', strtotime($w->workout_date)) }}</span>
                </div>
                <div>
                  <h4 class="font-bold text-lg group-hover:text-indigo-600 transition">{{ $w->title }}</h4>
                  <p class="text-xs font-bold uppercase 
                                        {{ $w->status == 'Finished' ? 'text-green-400' : ($w->status == 'On Progress' ? 'text-blue-400' : 'text-orange-400') }}">
                    {{ $w->status }}
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-8">
                <div class="flex items-center gap-2">
                  <div class="p-2 bg-orange-50 text-orange-500 rounded-lg">
                    <i class="fas {{ $w->category == 'Running' ? 'fa-running' : ($w->category == 'Yoga' ? 'fa-spa' : 'fa-bicycle') }}"></i>
                  </div>
                  <span class="text-sm font-bold text-gray-400">{{ $w->category }}</span>
                </div>

                <form action="{{ route('workout.updateStatus', $w->id) }}" method="POST">
                  @csrf @method('PATCH')

                  <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition active:scale-95">
                    {{ $w->status == 'Unfinished' ? 'Start Workout' : ($w->status == 'On Progress' ? 'Set Finish' : 'Completed') }}
                  </button>
                </form>
              </div>
            </div>
            @endforeach
          </div>

          <div class="col-span-4 space-y-6 animate__animated animate__fadeInRight">
            <div class="bg-white p-8 rounded-[32px] shadow-sm">
              <h3 class="text-xl font-bold mb-6 text-center">April 2026</h3>
              <div class="grid grid-cols-7 gap-4 text-center text-sm font-bold text-gray-400">
                <span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span>
                @for($i=1; $i<=30; $i++)
                  <span class="p-2 rounded-xl {{ $i == 22 ? 'bg-orange-500 text-white shadow-lg shadow-orange-200' : 'hover:bg-gray-50' }}">{{ $i }}</span>
                  @endfor
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </x-app-layout>
</body>

</html>