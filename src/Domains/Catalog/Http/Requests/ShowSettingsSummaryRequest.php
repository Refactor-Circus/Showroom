<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Catalog\Http\Requests;

use Illuminate\Http\JsonResponse;
use RefactorCircus\Keystone\Http\Requests\Request;
use RefactorCircus\Showroom\Domains\Catalog\Actions\ShowSettingsSummaryAction;
use RefactorCircus\Showroom\Domains\Catalog\Resources\SettingsSummaryResource;

final class ShowSettingsSummaryRequest extends Request
{
    /**
     * Reading the settings takes `showroom.settings.view`, asked of the
     * bound `Permissions` (a role store, or the host's Gate).
     */
    public function authorize(): bool
    {
        return parent::authorize() && $this->authorizer()->allows($this->user(), 'showroom.settings.view');
    }

    public function persist(): JsonResponse
    {
        $summary = app(ShowSettingsSummaryAction::class)->execute();

        return (new SettingsSummaryResource($summary))->response();
    }
}
