<?php

namespace App\PostTypes\Panels\Support;

use App\PostTypes\Panels\Panel;
use Illuminate\Support\Facades\Blade;

final class Renderer
{
    /**
     * Output a filled shell for every panel this request can open, including panels linked from panel content.
     */
    public function render(): void
    {
        echo '<div id="panel-shells">';

        $printed = [];

        do {
            $pending = array_values(array_diff(Registry::all(), $printed));

            if ($pending === []) {
                break;
            }

            foreach ($pending as $id) {
                $printed[] = $id;
                $panel = Panel::findPublished($id);

                if (! $panel) {
                    continue;
                }

                echo static::shell($panel);

                foreach ($panel->relatedIds() as $relatedId) {
                    Registry::register($relatedId);
                }
            }
        } while (true);

        echo '</div>';
    }

    /**
     * Dialog or drawer with its block content already rendered.
     */
    public static function shell(Panel $panel): string
    {
        $template = $panel->presentation() === 'drawer'
            ? <<<'BLADE'
                <x-ui.drawer
                    :data-ref="$dataRef"
                    :size="$size"
                    :position="$position"
                    :aria-label="$title"
                >
                    {!! $content !!}
                </x-ui.drawer>
            BLADE
            : <<<'BLADE'
                <x-ui.dialog
                    :data-ref="$dataRef"
                    :size="$size"
                    :aria-label="$title"
                >
                    {!! $content !!}
                </x-ui.dialog>
            BLADE;

        return Blade::render($template, [
            'dataRef' => $panel->dataRef(),
            'title' => (string) ($panel->title ?? ''),
            'size' => $panel->size(),
            'position' => $panel->position(),
            'content' => $panel->renderedContent(),
        ]);
    }
}
