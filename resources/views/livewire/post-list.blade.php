<div class=" px-3 lg:px-7 py-6">
    <div class="flex justify-between items-center border-b border-gray-100">
        <div class="text-gray-600">
            @if($this->activeCategory)
                <button wire:click="clearFilters" class="gray-500 text-xs mr-3">X</button>
                {{__('blog.all_posts_from')}} :
                <x-badge
                    wire:navigate href="{{request()->fullUrlWithQuery(['category'=>$this->activeCategory->slug])}}"
                    bgColor="{{$this->activeCategory->bg_color}}" textColor="{{$this->activeCategory->text_color}}">
                    {{$this->activeCategory->title}}
                </x-badge>
            @endif
            @if($search)
                {{__('blog.containing')}} : <strong>{{$search}}</strong>
            @endif
        </div>
        <div class="flex items-center space-x-4 font-light ">
            <x-label>{{__('blog.popular')}}</x-label>
            <x-checkbox wire:model.live="popular"/>
            <button wire:click="setSort('desc')"
                    class="{{$sort==='desc'?'text-gray-900 py-4 border-b border-gray-700':'text-gray-500 py-4'}}">
                {{__('latest')}}
            </button>
            <button wire:click="setSort('asc')"
                    class="{{$sort==='asc'?'text-gray-900 py-4 border-b border-gray-700':'text-gray-500 py-4'}}">
                {{__('blog.oldest')}}
            </button>
        </div>
    </div>
    <div class="py-4">
        @foreach($this->posts as $post)
            <x-posts.post-item wire:key="{{$post->id}}" :post="$post"/>
        @endforeach
    </div>
    <div class="my-3">
        {{$this->posts->onEachSide(1)->links()}}
    </div>
</div>
