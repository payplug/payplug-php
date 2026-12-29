<?php
namespace Payplug\Exception;

/**
 * Invalid resource identifier (empty, "." or "..", or not a scalar) given to build an API URL.
 */
class InvalidResourceIdException extends PayplugException
{
}
