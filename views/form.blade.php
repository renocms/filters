<?php /** @var \Filters\FiltersContainer $filters */ ?>
<?php /** @var \Filters\Interfaces\FilterInterface $filter */ ?>
<form class="filters-form" id="filters" action="" method="get">
    @foreach ($filters->getAvailableFilters() as $filter)
        @include($filter->getViewName(), ['filter' => $filter])
    @endforeach

    @if (!empty($page))
        <input type="hidden" name="page" value="{{ $page }}">
    @endif

    <button type="submit"></button>
</form>
