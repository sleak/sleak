<?php

namespace App\View\Components\Ui\VideoPlayToggle;

use App\View\Concerns\RendersSiblingView;
use Roots\Acorn\View\Component;

/**
 * Play and pause button for a background video. It reads `videoPlaying` from
 * the surrounding `video` Alpine component and dispatches `video-toggle`.
 */
class VideoPlayToggle extends Component
{
    use RendersSiblingView;
}
