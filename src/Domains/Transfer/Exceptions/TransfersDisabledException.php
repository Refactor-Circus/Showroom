<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Exceptions;

use RefactorCircus\Showroom\Exceptions\ShowroomException;

/**
 * Imports, exports and feeds run as Impex flows, and the host switched them
 * off (`showroom.transfers.enabled`, or a published `showroom.impex.enabled`,
 * false).
 */
final class TransfersDisabledException extends ShowroomException
{
    /**
     * Not implemented here: the feature exists, but this application has it
     * switched off.
     */
    protected int $status = 501;

    public const string MESSAGE = 'showroom::showroom.transfers_disabled';

    public static function make(): self
    {
        $message = __(self::MESSAGE);

        return new self(is_string($message) ? $message : self::MESSAGE);
    }
}
