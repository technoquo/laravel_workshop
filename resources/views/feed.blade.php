<x-layout title="PIXL-Feed">

  <!-- navigation -->

   @include('partials.navigation')
  <!-- Content -->
  <main class="py-4 flex grow flex-col gap-4 overflow-y-auto no-scrollbar px-4 -mx-4">
    <div class="mt-4 h-full">
    <nav class="overflow-x-auto [scrollbar-width:none]">
      <ul class="min-w-max flex justify-end gap-8 text-sm mt-1">
        <li><a href="#">For you</a></li>
        <li><a class="text-pixl-light/60 hover:text-pixl-light/80" href="#">Idea Streams</a></li>
        <li><a class="text-pixl-light/60 hover:text-pixl-light/80" href="#">Following</a></li>
      </ul>
    </nav>
  </div>
    <!-- Post prompt-->
    <div class="flex mt-8 gap-4 items-start border-b border-pixl-light/10 pb-4 mb-8">
      <a href="/profile.html" class="shrink-0">
        <img src="/images/adrian.png" alt="User Avatar for Adrian" class="size-10 object-cover" />
      </a>
       @include('partials.post-form', [
            'labelText' => "Post Loby",
            'fieldName' => "post",
            'placeholder' => "What's up _adrian?"
          ])

    </div>

    <!-- Feed -->
    <ol class="mt-4">
      <!-- Feed item -->
      @foreach($feedItems as $feedItem)
        @include('partials.feed-item', compact('feedItem'))
      @endforeach
      <!-- More feed items -->
    </ol>

    <footer class="mt-30 ml-14">
      <p class="text-center">That's all folks!</p>
      <hr class="border-pixl-light/10 my-4" />
      <!-- white noise -->
      <div class="h-20 bg-[url('../images/white-noise.gif')]"></div>

    </footer>

  </main>
  <!-- Sidebar -->
  <aside class="w-80 shrink-0 py-4 overflow-y-auto no-scrollbar px-4 -mx-4 hidden lg:block">
    <input type="text" placeholder="#Search an idea or pixel" class="w-full border-pixl-light/50 text-sm" />
    <hr class="border-pixl-light/10 mt-2" />
    <!-- Artists to Follow -->
    <div class=" border-pixl-light/10 mt-10 border p-4">
      <h2 class="text-pixl-light/60 text-sm">Artists to Follow</h2>
      <ol class="flex flex-col gap-4 mt-4">
        <li class="flex items-center justify-between gap-4">
          <div class="flex items-center gap-2.5">
            <img src="/images/alessia.png" alt="Avatar of Alessia" class="size-8 object-cover" />
            <p class="text-sm truncate">alessia_draws</p>
          </div>
          <button
            class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border border-pixl/50 hover:border-pixl/60 active:border-pixl/75 px-2 py-1 text-pixl text-sm">Follow</button>
        </li>
        <li class="flex items-center justify-between gap-4">
          <div class="flex items-center gap-2.5">
            <img src="/images/anne.png" alt="Avatar of Janne" class="size-8 object-cover" />
            <p class="text-sm truncate">just_anne</p>
          </div>
          <button
            class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border border-pixl/50 hover:border-pixl/60 active:border-pixl/75 px-2 py-1 text-pixl text-sm">Follow</button>
        </li>
        <li class="flex items-center justify-between gap-4">
          <div class="flex items-center gap-2.5">
            <img src="/images/mr-anderson.png" alt="Avatar of Mr. Anderson" class="size-8 object-cover" />
            <p class="text-sm truncate">Mr Anderson</p>
          </div>
          <button
            class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border border-pixl/50 hover:border-pixl/60 active:border-pixl/75 px-2 py-1 text-pixl text-sm">Follow</button>
        </li>
        <li class="flex items-center justify-between gap-4">
          <div class="flex items-center gap-2.5">
            <img src="/images/michael.png" alt="Avatar of Michael" class="size-8 object-cover" />
            <p class="text-sm truncate">Msichael</p>
          </div>
          <button
            class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border border-pixl/50 hover:border-pixl/60 active:border-pixl/75 px-2 py-1 text-pixl text-sm">Follow</button>
        </li>
      </ol>
      <a href="#" class="text-pixl-light/60 text-sm mt-4 inline-block">Show more</a>
    </div>
    <!-- Follow idea streams -->
    <div class=" border-pixl-light/10 mt-4 border p-4">
      <h2 class="text-pixl-light/60 text-sm">Follow Idea Streams</h2>
      <ol class="flex flex-col gap-2.5 mt-4">
        <li class="flex items-center justify-between gap-4">
          <p class="text-sm truncate">Breakfast ideas and whatever</p>
          <button
            class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border border-pixl/50 hover:border-pixl/60 active:border-pixl/75 px-1.5 py-0.5 text-pixl text-2xl leading-none">+</button>
        </li>
        <li class="flex items-center justify-between gap-4">
          <p class="text-sm truncate">Quick book to read</p>
          <button
            class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border border-pixl/50 hover:border-pixl/60 active:border-pixl/75 px-1.5 py-0.5 text-pixl text-2xl leading-none">+</button>
        </li>
        <li class="flex items-center justify-between gap-4">
          <p class="text-sm truncate">Inspiration for Art</p>
          <button
            class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border border-pixl/50 hover:border-pixl/60 active:border-pixl/75 px-1.5 py-0.5 text-pixl text-2xl leading-none">+</button>
        </li>

      </ol>
      <a href="#" class="text-pixl-light/60 text-sm mt-4 inline-block">Show more</a>
    </div>
  </aside>
 

</x-layout>