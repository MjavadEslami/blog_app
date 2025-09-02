@props(['post'])
<article class="[&:not(:last-child)]:border-b border-gray-100 pb-10">
    <div class="article-body grid grid-cols-12 gap-3 mt-5 items-start">
        <div class="article-thumbnail col-span-4 flex items-center">
            <a href="{{route('blogs.show',$post)}}">
                <img class="mw-100 mx-auto rounded-xl"
                     src="{{Storage::disk('public')->url($post->image)}}"
                     alt="thumbnail">
            </a>
        </div>
        <div class="col-span-8">
            <div class="article-meta flex py-1 text-sm items-center">
                <x-posts.author :author="$post->author"/>
                <span class="text-gray-500 text-xs">. {{$post->published_at->diffForHumans()}}</span>
            </div>
            <h2 class="text-xl font-bold text-gray-900">
                <a href="http://127.0.0.1:8000/blog/first%20post">
                    {{$post->title}}
                </a>
            </h2>

            <p class="mt-2 text-base text-gray-700 font-light">
                {{$post->getExcerpt()}}
            </p>
            <div class="article-actions-bar mt-6 flex items-center justify-between">
                <div class="flex gap-2">
                    @foreach($post->categories as $category)
                        <x-badge wire:key="category_{{$category->id}}"
                                wire:navigate href="{{request()->fullUrlWithQuery(['category'=>$category->slug])}}"
                                bgColor="{{$category->bg_color}}" textColor="{{$category->text_color}}">
                            {{$category->title}}
                        </x-badge>
                    @endforeach
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-500 text-sm">{{$post->getReadingTime()}} min read</span>
                    </div>
                </div>
                <div>
                    <livewire:like-button wire:key="'post_like_button_'.$post->id" :post="$post"/>
                </div>
            </div>
        </div>
    </div>
</article>

