 <li class="flex items-start gap-4 not-first:pt-2.5">
            <a href="{{ route('profile.show', $postModel->profile) }}" class="shrink-0">
            <img src="{{ $postModel->profile->avatar_url }}" alt="User Avatar for {{ $postModel->profile->display_name }}" class="size-10 object-cover" />
            </a>
            <div class="grow pt-1.5">
            <div class="border-pixl-light/10  border-b pb-5">
                <!-- User meta -->
                <div class="flex justify-between items-center gap-4">
                <div class="flex gap-2.5 items-center">
                    <p><a class="hover:underline" href="/{{ $postModel->profile->handle }}">{{ $postModel->profile->display_name }}</a></p>
                    <p class="text-xs text-pixl-light/40"><a href="{{ route('posts.show', [$postModel->profile, $postModel] )}}">{{ $postModel->created_at }}</a></p>
                    <p>
                    <a class="text-xs text-pixl-light/40 hover:text-pixl-light/60" href="/{{ $postModel->profile->handle }}">{{ $postModel->profile->handle }}</a>
                    </p>
                </div>
                <button class="flex gap-[3px] group py-2" aria-label="Post options">
                    <span class="size-1 bg-pixl-light/40 group-hover:bg-pixl-light/60"></span>
                    <span class="size-1 bg-pixl-light/40 group-hover:bg-pixl-light/60"></span>
                    <span class="size-1 bg-pixl-light/40 group-hover:bg-pixl-light/60"></span>
                </button>
                </div>
                <!-- Post content -->
                <div class="mt-4 text-sm flex flex-col gap-3 [&_a]:text-pixl [&_a]:hover:underline">
               {!! $postModel->content !!}

                @if ($postModel->isRepost() && $postModel->content != null)
                     <ul>
                           <x-post 
                              :postModel="$postModel->repostOf"
                              :showEngagement="false"
                              
                            />
                           
                     </ul>

                @endif
                </div>
                  @if($showEngagement)
                <!-- Action buttons-->
                        <div class="flex justify-between items-center gap-4 mt-6">
                            <div class="flex items-center gap-8">
                            
                                <!-- Like -->
                               <x-like-button :active="$postModel->has_liked" :count="$postModel->likes_count" id="{{ $postModel->id }}" />
                                <!-- Comment -->
                               <x-reply-button :count="$postModel->replies_count" id="{{ $postModel->id }}" />
                                <!-- Re post-->
                               <x-repost-button :active="$postModel->has_reposted" :count="$postModel->reposts_count" id="{{ $postModel->id }}" />
                            
                            </div>
                    
                            <div class="flex items-center gap-3">
                                <!-- Save -->
                                <x-save-button id="{{ $postModel->id }}" />
                                <!-- Share -->
                                <x-share-button id="{{ $postModel->id }}" />
                            </div>
                        </div>
                   @endif  
                   
                   {{-- <x-reply-form :post="$postModel" /> --}}
            </div>  

            @if($showReplies)
             <!-- Threaded replies -->
                <ol>
                    <!-- Reply  -->
                    @foreach($postModel->replies as $reply)
                       <x-reply :postModel="$reply" :showEngagement="$showEngagement" :showReplies="$showReplies" />
                      
                    @endforeach
                    <!-- More replies -->
                </ol>       
            @endif  
            </div>
        </li>