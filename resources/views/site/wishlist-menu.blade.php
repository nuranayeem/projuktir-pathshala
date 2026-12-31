{{-- "Wishlist" in the menu of the students: app/Site/AddWishlist.php --}}
<li class="eduex-menu-item">
    <a href="{{ route('student.wishlist') }}" data-title="Wishlist"
        class="eduex-menu-link {{ request()->routeIs('student.wishlist') ? 'active' : '' }}">
        <i class="hgi-stroke hgi-favourite eduex-item-icon"></i>
        <span class="eduex-item-text">Wishlist</span>
    </a>
</li>
