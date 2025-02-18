@props(['menuitems' => []])

<div class="card w-100 position-absolute start-0 nav-menu no-radius border-0 shadow _customdropdown-menu z-0" style="margin-top: 4vh; height: 40vh;">
    <div class="card-body">
        @if($menuitems)
            <ul>
                @foreach($menuitems as $menuitem)
                    <li>{{ $menuitem }}</li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
