<?php

namespace App\View\Composers;

use Illuminate\View\View;

class LayoutComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $view->with([
            'appName' => config('app.name'),
            'appEnv' => app()->environment(),
        ]);
    }
}
