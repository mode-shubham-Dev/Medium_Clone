<x-app-layout>
    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <h1 class="text-2xl mb-4">
                    {{ $post->title }}
                </h1>

                {{-- User Avatar --}}
                <div class="flex gap-4">
                    <x-user-avatar :user="$post->user" />

                    <div>
                        <x-follow-ctr :user="$post->user" class="flex gap-2">
                            <a href="{{ route('profile.show', $post->user) }}" class="hover:text-emerald-600">
                                {{ $post->user->name }}
                            </a>
                            
                            @auth
                                &middot;
                                <button href="#" x-text="following ? 'Unfollow' : 'Follow'" @click="follow()"
                                    :class="following ? 'bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition' 
                                                        :'bg-emerald-500 text-white px-3 py-1 rounded hover:bg-emerald-600 transition'">
                                </button>
                            @endauth
                        </x-follow-ctr>

                    </div>
                    <div class="flex gap-2 text-sm text-gray-500">
                        {{ $post->readTime() }} min read
                        &middot;
                        {{ $post->created_at->format('M d, Y') }}
                    </div>
                </div>

            </div>

            {{--Clap Section --}}
            <x-clap-button :post="$post" />

            {{-- Clap Section --}}

            {{-- Content Section --}}
            <div class="mt-8">
                <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="w-full" />

                <div class="mt-4">
                    {{ $post->content }}

                </div>
            </div>
            <div class="mt-8 ">
                <span class="px-4 py-2 bg-gray-300 rounded-xl ">
                    {{ $post->category->name }}
                </span>
            </div>
            <x-clap-button :post="$post" />
        </div>
    </div>
    </div>
</x-app-layout>