<ul>
    @foreach(getSidebarMenu() as $menu)
        @if(!empty($menu['children']))
            @php
                $active = collect($menu['children'])
                    ->contains(fn($child) => request()->routeIs($child['route']));
            @endphp

            <li class="submenu {{ $active ? 'active subdrop' : '' }}">
                <a href="javascript:void(0);" class="{{ $active ? 'active subdrop' : '' }}">
                    <i class="{{ $menu['icon'] }}"></i>
                    <span>{{ $menu['title'] }}</span>
                    <span class="menu-arrow"></span>
                </a>

                <ul style="{{ $active ? 'display:block;' : '' }}">
                    @foreach($menu['children'] as $child)
                        <li>
                            <a href="{{ route($child['route']) }}"
                                class="{{ request()->routeIs($child['route']) ? 'active' : '' }}">
                                {{ $child['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
        @else
            <li>
                <a href="{{ route($menu['route']) }}"
                    class="{{ request()->routeIs($menu['route']) ? 'active' : '' }}">
                    <i class="{{ $menu['icon'] }}"></i>
                    <span>{{ $menu['title'] }}</span>
                </a>
            </li>
        @endif
    @endforeach
</ul>