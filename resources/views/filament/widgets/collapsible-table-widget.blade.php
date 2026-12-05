<x-filament-widgets::widget>
    <x-filament::section
        :heading="$this->getWidgetHeading()"
        :collapsed="$this->isWidgetCollapsedByDefault()"
        collapsible
        persist-collapsed
    >
        @if ($badges = $this->getWidgetBadges())
            <x-slot name="afterHeader">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($badges as $badge)
                        <x-filament::badge :color="$badge['color']">
                            {{ $badge['label'] ? $badge['label'].': ' : '' }}{{ $badge['count'] }}
                        </x-filament::badge>
                    @endforeach
                </div>
            </x-slot>
        @endif

        {{ $this->table }}
    </x-filament::section>
</x-filament-widgets::widget>
