<?php

$path = __DIR__.'/../resources/views/livewire/guest/welcome.blade.php';
$lines = file($path);
$head = array_slice($lines, 0, 304);
$featuredInsert = <<<'BLADE'
                @include('livewire.guest.partials.welcome-featured-filters', [
                    'featuredFilterOptions' => $featuredFilterOptions,
                    'featuredFilter' => $featuredFilter,
                ])
            </div>
        </section>
BLADE;
$tail = array_slice($lines, 956);
file_put_contents($path, implode('', $head).$featuredInsert.implode('', $tail));
echo "Patched properties section\n";