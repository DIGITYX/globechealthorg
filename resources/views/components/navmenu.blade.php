@props(['menuitems' => [], 'wideFirstColumn' => false])

<div class="card w-100 position-absolute start-0 nav-menu no-radius border-0 shadow _customdropdown-menu z-0" style="margin-top: 4vh; min-height: 27vh; max-height: 65vh; overflow: hidden;">
    <div class="card-body p-0">
        <div class="card border-0 bg-transparent">
            <div class="row g-0">
                <div class="col-md-4">
                    <img loading="lazy" decoding="async" src="https://img.freepik.com/free-photo/creative-people-working-office_23-2147656715.jpg" class="img-fluid menu-img p-2 shadow-sm" alt="menu-img">
                </div>
                @if(!empty($menuitems))
                <div class="col-md-8" style="max-height: 65vh; overflow-y: auto;">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            @foreach(array_chunk($menuitems, 5) as $index => $chunk)
                            <div class="col px-2{{ $wideFirstColumn && $index === 0 ? ' nav-menu-first-col' : '' }}">
                                <div class="card bg-transparent border-0">
                                    <div class="card-body p-0">
                                        <ul class="list-group list-group-flush">
                                            @foreach($chunk as $menuitem)
                                            <a href="{{ $menuitem['linkAddress'] }}" class="list-group-item text-capitalize fze main-font font-500 border-bottom-0">
                                                {{ $menuitem['linkName'] }}
                                            </a>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
