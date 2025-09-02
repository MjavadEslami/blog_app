<footer class="text-sm space-x-4 flex items-center border-t border-gray-100 flex-wrap justify-between py-4 ">
    <div class="flex gap-4">
        <a class="text-gray-500 hover:text-yellow-500" href="">{{__('menu.login')}}</a>
        <a class="text-gray-500 hover:text-yellow-500" href="">{{__('menu.profile')}}</a>
        <a class="text-gray-500 hover:text-yellow-500" href="">{{__('menu.blogs')}}</a>
    </div>
    <div class="flex gap-4">
        <a wire:navigate href="{{route('locale','us')}}">
            <x-flag-country-us class="w-6"/>
        </a>
        <a wire:navigate href="{{route('locale','fr')}}">
            <x-flag-country-fr class="w-6"/>
        </a>
    </div>
</footer>
