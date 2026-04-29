<?php /** @var \Filters\Interfaces\FilterInterface $filter */ ?>
<?php /** @var \Filters\Interfaces\FilterValueInterface $value */ ?>
<div class="filter-block filter-block-slider filter-block-{{ $filter->getName() }}">
    <div class="filter-title">{{ $filter->getLabel() }}</div>

    <div class="filter-inner filter-inner-slider">
        @spaceless
            @foreach ($filter->getAvailableValues() as $key => $value)
                <div class="value">
                    <input
                        type="text"
                        name="f[{{ $filter->getName() }}][{{ $key }}]"
                        value="{{ $filter->getSelectedValue($key)?->getValue() }}"
                        class="form-control fltr_{{ $key }}"
                        data-{{ $key }}-val="{{ $value->getValue() }}"
                    >
                </div>
            @endforeach
        @endspaceless

        <div class="filter-slider">
            <div class="fltr_slider"></div>
        </div>

        <div class="value-limits">
            <span class="minCost pull-xs-left"></span>
            <span class="maxCost pull-xs-right"></span>
        </div>
    </div>
</div>
