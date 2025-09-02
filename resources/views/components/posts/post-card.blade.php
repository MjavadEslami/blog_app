@props(['post'])
<div {{$attributes}}>
    <a wire:navigate href="{{route('blogs.show',$post)}}">
        <div class="w-full">
            <img class="w-full object-cover h-[270px] rounded-xl" alt=""
                 src="{{\Illuminate\Support\Facades\Storage::disk('public')->url($post->image)}}">
        </div>
    </a>
    <div class="mt-3">
        <div class="flex  justify-between items-center mb-2">
            <div class="flex gap-1">
                @foreach($post->categories->take(4) as $category)
                    <x-badge wire:navigate href="{{route('blogs.index',['category'=>$category->slug])}}"
                             bgColor="{{$category->bg_color}}" textColor="{{$category->text_color}}">
                        {{$category->title}}
                    </x-badge>
                @endforeach
            </div>
            <p class="text-gray-500 text-sm">{{$post->published_at}}</p>
        </div>
        <a href="#" class="text-xl font-bold text-gray-900">{{$post->title}}</a>
    </div>

</div>
