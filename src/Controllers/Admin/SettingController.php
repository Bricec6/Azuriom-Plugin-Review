<?php

namespace Azuriom\Plugin\Review\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Models\ActionLog;
use Azuriom\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display the review settings page.
     */
    public function show()
    {
        return view('review::admin.settings', [
            'perPage' => setting('review.per-page', 9),
            'displayImported' => setting('review.display-imported', true),
            'averageImported' => setting('review.average-imported', true),
            'maxReviews' => setting('review.max-reviews', 1),
            'cooldownDays' => setting('review.cooldown-days', 0),
        ]);
    }

    /**
     * Update the settings.
     */
    public function save(Request $request)
    {
        $validated = $this->validate($request, [
            'per-page' => ['required', 'integer', 'min:1', 'max:100'],
            'max-reviews' => ['required', 'integer', 'min:0', 'max:100'],
            'cooldown-days' => ['required', 'integer', 'min:0', 'max:365'],
        ]);

        Setting::updateSettings([
            'review.per-page' => $validated['per-page'],
            'review.max-reviews' => $validated['max-reviews'],
            'review.cooldown-days' => $validated['cooldown-days'],
            'review.display-imported' => $request->boolean('display-imported'),
            'review.average-imported' => $request->boolean('average-imported'),
        ]);

        ActionLog::log('review.settings.updated');

        return to_route('review.admin.settings')
            ->with('success', trans('messages.status.success'));
    }
}
