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

            @foreach($feedItems as $feedItem)
              <!-- Feed item -->
                @include('partials.feed-item', compact('feedItem'))
            @endforeach
      
      
        <!-- More feed items -->
        </ol>

        <footer class="mt-30 ml-14">
        <p class="text-center">That's all folks!</p>
        <hr class="border-pixl-light/10 my-4" />
        <!-- white noise -->
        <div class="h-20 bg-[url('/images/white-noise.gif')]"></div>

        </footer>

  </main>

  @include('partials.aside')
</x-layout>