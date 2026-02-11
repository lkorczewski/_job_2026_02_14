<?php

declare(strict_types=1);

namespace App\Infrastructure\Symfony\Bus;

use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;

final readonly class LoggerMiddleware implements MiddlewareInterface
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public function handle(Envelope $envelope, StackInterface $stack): Envelope
    {
        $startTime = microtime(true);

        $envelope = $stack->next()->handle($envelope, $stack);

        $duration = microtime(true) - $startTime;

        $this->logger->info('Message processed', [
            'message' => get_class($envelope->getMessage()),
            'duration' => $duration * 1000,
        ]);

        return $envelope;
    }
}
