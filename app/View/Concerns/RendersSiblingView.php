<?php

namespace App\View\Concerns;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use ReflectionClass;

/**
 * Render the Blade view that sits next to the component class.
 *
 * Ui/Dialog/Dialog.php renders Ui/Dialog/dialog.blade.php. The file name is
 * the class name in kebab case, the same as the tag's last segment
 * (SwitchControl => switch-control.blade.php).
 *
 * Parity components resolve the same sibling view on their own.
 */
trait RendersSiblingView
{
    /** @var array<class-string, string> */
    protected static array $siblingViewPaths = [];

    /**
     * @return View
     */
    public function render()
    {
        return view()->file($this->siblingViewPath());
    }

    protected function siblingViewPath(): string
    {
        return self::$siblingViewPaths[static::class] ??= (function (): string {
            $reflection = new ReflectionClass(static::class);

            return dirname((string) $reflection->getFileName())
                .DIRECTORY_SEPARATOR
                .Str::kebab($reflection->getShortName())
                .'.blade.php';
        })();
    }
}
