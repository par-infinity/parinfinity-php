<?php

namespace ParInfinity;

/**
 * The connection broke or timed out after the request was sent: the API may have processed it. Check before repeating
 * a send, a call or an order, or you can be charged twice.
 */
class ResultUnknown extends \RuntimeException
{
}
