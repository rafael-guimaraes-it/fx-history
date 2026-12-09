<?php

namespace App\Exceptions;

use RuntimeException;

/** The external provider failed (timeout, HTTP error, unexpected payload). */
class RateSourceException extends RuntimeException {}
