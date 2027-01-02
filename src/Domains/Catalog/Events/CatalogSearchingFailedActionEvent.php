<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Catalog\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Catalog\Data\SearchCatalogData;
use Throwable;

/**
 * `SearchCatalogAction` threw after it announced
 * `CatalogSearchingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class CatalogSearchingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public SearchCatalogData $data,
    ) {}
}
