<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

class UnauthenticatedException extends ActionException
{
    public function __construct(string $message = '', int $code = Response::HTTP_UNAUTHORIZED)
    {
        parent::__construct($message, $code);

        $this->message = empty($message) ? Response::$statusTexts[$code] : $message;
        $this->code = $code;
    }
}
