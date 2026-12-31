{{-- "Batches" in the menu of the teachers: app/Site/AddBatches.php --}}
<li class="eduex-menu-item">
    <a href="{{ route('instructor.batches') }}" data-title="Batches"
        class="eduex-menu-link {{ request()->routeIs('instructor.batches') ? 'active' : '' }}">
        <i class="hgi-stroke hgi-calendar-03 eduex-item-icon"></i>
        <span class="eduex-item-text">Batches</span>
    </a>
</li>
