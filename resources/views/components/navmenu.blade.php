@props(['menuitems' => []]) <!-- Default value set as an empty array -->

<div class="card w-100 position-absolute start-0 nav-menu no-radius border-0 shadow _dropdown-menu" style="margin-top: 4vh;">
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
