<?php /** @var \Filters\Interfaces\FilterInterface $filter */ ?>
<?php /** @var \Filters\Interfaces\FilterValueInterface $value */ ?>
<div class="filter-block filter-block-checkbox filter-block-{{ $filter->getName() }}">
    <div class="filter-title">{{ $filter->getLabel() }}</div>

    @foreach ($filter->getAvailableValues() as $value)
        <div class="checkbox-row">
            <label class="checkbox-label{{ $value->isDisabled() ? ' disabled' : '' }}">
                @spaceless
                    <span class="checkbox-wrap">
                        <input
                            type="checkbox"
                            name="f[{{ $filter->getName() }}][]"
                            value="{{ $value->getValue() }}"
                            {{ $value->isSelected() ? ' checked' : '' }}
                            {{ $value->isDisabled() ? ' disabled' : '' }}
                        >
                        <span class="checkbox"></span>
                    </span>
                @endspaceless
                {{ $value->getTitle() }}
                <span class="fltr_count">{{ $value->getCount() }}</span>
            </label>
        </div>
    @endforeach
</div>
