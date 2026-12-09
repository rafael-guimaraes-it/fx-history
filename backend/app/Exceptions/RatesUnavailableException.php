<?php

namespace App\Exceptions;

use RuntimeException;

/** The provider failed and there is no previous value to fall back on. */
class RatesUnavailableException extends RuntimeException {}
