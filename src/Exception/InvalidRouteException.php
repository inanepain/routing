<?php

/**
 * Inane: Routing
 *
 * HTTP Routing using attributes.
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.6
 *
 * @author Philip Michael Raab<philip@cathedral.co.za>
 * @package inanepain\routing
 * @category routing
 *
 * @license UNLICENSE
 * @license https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

namespace Inane\Routing\Exception;

/**
 * Exception thrown when variable is not a Route
 *
 * @implements \Inane\Stdlib\Exception\ExceptionInterface
 *
 * @version $Version$
 */
class InvalidRouteException extends InvalidArgumentException {
    // base code for invalid argument exceptions
    protected $code = 755;
}
