<?php

declare(strict_types=1);

namespace App\Infrastructure\Symfony\Bus;

use App\Application\FetchOrders\FetchOrdersCommand;
use App\Domain\Order\GetOrdersResult;
use App\Domain\Order\GetOrdersStatus;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

final readonly class LoggerMiddleware implements MiddlewareInterface
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public function handle(Envelope $envelope, StackInterface $stack): Envelope
    {
        $this->logBeginning($envelope);

        $startTime = microtime(true);

        $envelope = $stack->next()->handle($envelope, $stack);

        $duration = microtime(true) - $startTime;

        $this->logConclusion($envelope, $duration);

        return $envelope;
    }

    private function logBeginning(Envelope $envelope): void
    {
        $message = $envelope->getMessage();

        $arguments = $this->getArguments($message);

        $this->logger->info('Message received', [
            'message' => get_class($message),
            'arguments' => $arguments,
        ]);
    }

    private function getArguments(object $message): array
    {
        $arguments = [];
        if ($message instanceof FetchOrdersCommand) {
            $arguments = [
                'id' => $message->id,
                'source' => $message->source,
            ];
        }

        return $arguments;
    }

    public function logConclusion(Envelope $envelope, float $duration): void
    {
        $message = $envelope->getMessage();
        $result = $envelope->last(HandledStamp::class)->getResult();
        $arguments = $this->getArguments($message);

        if ($result instanceof GetOrdersResult && $result->status === GetOrdersStatus::ERROR) {
            $this->logger->error('Message processing error', [
                'message' => get_class($message),
                'arguments' => $arguments,
                'error' => $result->message,
                'exception' => $result->exception,
                'response' => $result->response,
            ]);
        } else {
            $this->logger->info('Message processed', [
                'message' => get_class($message),
                'arguments' => $arguments,
                'duration_ms' => $duration * 1000,
            ]);
        }
    }
}
