{{-- "Reviews" in the menu of the students: app/Site/AddWishlist.php --}}
<li class="eduex-menu-item">
    <a href="{{ route('student.reviews') }}" data-title="Reviews"
        class="eduex-menu-link {{ request()->routeIs('student.reviews') ? 'active' : '' }}">
        <i class="hgi-stroke hgi-star eduex-item-icon"></i>
        <span class="eduex-item-text">Reviews</span>
    </a>
</li>
