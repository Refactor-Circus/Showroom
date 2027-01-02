<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use RefactorCircus\Keystone\Contracts\ActionFinishedEvent;
use RefactorCircus\Keystone\Contracts\ActionStartingEvent;
use RefactorCircus\Showroom\Domains\Flag\Actions\DeleteFlagAction;
use RefactorCircus\Showroom\Domains\Flag\Events\FlagDeletingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Flag\Models\FlagModel;

it('fires a failed event when an action throws, and lets the exception through', function (): void {
    $subject = (new FlagModel)->forceFill(['id' => 1]);
    $subject->exists = true;
    $gone = new RuntimeException('The database is gone.');
    $failed = [];
    $finished = [];
    $down = false;

    Event::listen(FlagDeletingFailedActionEvent::class, function (FlagDeletingFailedActionEvent $event) use (&$failed): void {
        $failed[] = $event;
    });
    Event::listen(ActionFinishedEvent::class, function (ActionFinishedEvent $event) use (&$finished): void {
        $finished[] = $event::class;
    });
    // Last in line, so listeners of the starting event still reach the database.
    Event::listen(ActionStartingEvent::class, function () use (&$down): void {
        $down = true;
    });
    DB::connection()->beforeExecuting(function () use (&$down, $gone): void {
        if ($down) {
            throw $gone;
        }
    });

    expect(fn (): mixed => app(DeleteFlagAction::class)->execute($subject))->toThrow($gone);
    $down = false;

    expect($failed)->toHaveCount(1)
        ->and($failed[0]->exception)->toBe($gone)
        ->and($failed[0]->flag)->toBe($subject)
        ->and($finished)->toBe([]);
});
