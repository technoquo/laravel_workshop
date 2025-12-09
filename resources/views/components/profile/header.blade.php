  <!-- Profile header -->
        <header>
            <img src="{{ $profile->cover_url }}" alt="Cover image for Cover" class="" />
            <div class="flex flex-wrap items-end gap-4 -mt-10 md:-mt-16 justify-between">
                <div class="flex gap-4 items-end">
                <img src="{{ $profile->avatar_url }}" alt="User Avatar for {{ $profile->display_name }}" class="size-32 object-cover" />
                <div class="flex flex-col md:gap-1 text-sm">
                    <p class="text-lg md:text-xl"> {{ $profile->display_name }}</p>
                    <p class="text-pixl-light/60 text-sm"> {{ "@{$profile->handle}" }}</p>
                </div>
                </div>
                <a href="#"
                class="bg-pixl-dark/50 hover:bg-pixl-dark/60 active:bg-pixl-dark/75 border border-pixl/50 hover:border-pixl/60 active:border-pixl/75 px-2 py-1 text-pixl text-sm">Edit
                Profile</a>
            </div>
            <div class="mt-8  [&_a]:text-pixl [&_a]:hover:underline">
                <p>{{ $profile->bio }}</p>
            </div>
            <dl class="mt-6 flex gap-6">
                <div class="flex gap-1.5">
                <dd>
                    {{ $profile->followings_count }}
                </dd>
                <dt class="text-pixl-light/60">Following</dt>
                </div>
                <div class="flex gap-1.5">
                <dd>
                    {{ $profile->followers_count }}
                </dd>
                <dt class="text-pixl-light/60">Followers</dt>
                </div>

            </dl>
        </header>
        <!-- Navigations/Tabs -->
        <div class="mt-6 h-full">
            <nav class="overflow-x-auto [scrollbar-width:none]">
                <ul class="min-w-max flex justify-end gap-8 text-sm mt-1">
                <li><a href="{{ route('profile.show', $profile) }}">Post</a></li>
                <li><a class="text-pixl-light/60 hover:text-pixl-light/80" href="{{ route('profile.replies', $profile) }}">Replies</a></li>
                <li><a class="text-pixl-light/60 hover:text-pixl-light/80" href="#">Highlights</a></li>
                <li><a class="text-pixl-light/60 hover:text-pixl-light/80" href="#">Inspiration Streams</a></li>
                </ul>
            </nav>
        </div>