
 <li class="relative flex items-start gap-4 pt-4 group/li">
                    <!-- Line-through -->
                    <div aria-hidden="true" class="bg-pixl-light/10 absolute top-0 left-5 h-full group-last/li:h-4 w-px">
                    </div>
                    <a href="{{ route('profile.show', $postModel->profile) }}" class="shrink-0 isolate">
                       
                        <img src="{{ $postModel->profile->avatar_url }}" 
                             alt="User Avatar for {{ $postModel->profile->display_name }}" 
                             class="size-10 object-cover" />
                    </a>
                    <div class="grow border-b border-pixl-light/10 pt-1.5 pb-5">
                        <div class="flex justify-between items-center gap-4">
                        <div class="flex gap-2.5 items-center">
                            <p><a class="hover:underline" href="{{ route('profile.show', $postModel->profile) }}">{{ $postModel->profile->display_name }}</a></p>
                            <p class="text-xs text-pixl-light/40"><a href="{{ route('posts.show', [$postModel->profile, $postModel]) }}">{{ $postModel->created_at }}</a></p>
                            <p>
                            <a class="text-xs text-pixl-light/40 hover:text-pixl-light/60"
                                href="{{ route('profile.show', $postModel->profile) }}">{{ $postModel->profile->handle }}</a>
                            </p>
                        </div>
                        <button class="flex gap-[3px] group py-2" aria-label="Post options">
                            <span class="size-1 bg-pixl-light/40 group-hover:bg-pixl-light/60"></span>
                            <span class="size-1 bg-pixl-light/40 group-hover:bg-pixl-light/60"></span>
                            <span class="size-1 bg-pixl-light/40 group-hover:bg-pixl-light/60"></span>
                        </button>
                        </div>
                        <div class="mt-4 text-sm flex flex-col gap-3">
                        {!! $postModel->content !!}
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