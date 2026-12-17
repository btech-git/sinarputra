<?php

class AccurateApiException extends CException
{
    /** @var integer HTTP status code, 0 when the request did not reach Accurate */
    public $httpStatus = 0;

    /** @var mixed decoded response body, if any */
    public $response;

    public function __construct($message, $httpStatus = 0, $response = null)
    {
        parent::__construct($message);
        $this->httpStatus = (int) $httpStatus;
        $this->response = $response;
    }
}
