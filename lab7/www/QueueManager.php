<?php

declare(strict_types=1);

use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class QueueManager
{
    private string $mainQueue = 'lab7_queue';
    private string $errorQueue = 'lab7_error_queue';
    private AMQPStreamConnection $connection;
    private AMQPChannel $channel;

    public function __construct()
    {
        try {
            $this->connection = new AMQPStreamConnection('rabbitmq', 5672, 'guest', 'guest');
            $this->channel = $this->connection->channel();
            $this->declareQueues();
        } catch (Throwable $exception) {
            throw new RuntimeException('Ошибка подключения к RabbitMQ', 0, $exception);
        }
    }

    public function publish(array $message): void
    {
        $this->publishToQueue($this->mainQueue, $message);
    }

    public function publishError(array $message): void
    {
        $this->publishToQueue($this->errorQueue, $message);
    }

    public function consume(callable $handler, ?callable $onError = null, int $maxMessages = 0): void
    {
        $processedMessages = 0;

        $this->channel->basic_qos(null, 1, null);
        $this->channel->basic_consume(
            $this->mainQueue,
            '',
            false,
            false,
            false,
            false,
            function (AMQPMessage $message) use ($handler, $onError, $maxMessages, &$processedMessages): void {
                $rawBody = $message->getBody();
                $payload = null;

                try {
                    $decoded = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);

                    if (!is_array($decoded)) {
                        throw new UnexpectedValueException('Сообщение должно быть JSON-объектом.');
                    }

                    $payload = $decoded;
                    $handler($payload, $rawBody);
                    $message->ack();
                } catch (Throwable $exception) {
                    $errorQueueException = null;

                    try {
                        $this->publishError([
                            'failed_at' => date('Y-m-d H:i:s'),
                            'error' => $exception->getMessage(),
                            'original_message' => $rawBody,
                        ]);
                    } catch (Throwable $publishException) {
                        $errorQueueException = $publishException;
                    }

                    if ($onError !== null) {
                        $onError($exception, $payload, $rawBody, $errorQueueException);
                    }

                    $message->ack();
                } finally {
                    $processedMessages++;

                    if ($maxMessages > 0 && $processedMessages >= $maxMessages) {
                        $message->getChannel()->basic_cancel($message->getConsumerTag());
                    }
                }
            }
        );

        while ($this->channel->is_consuming()) {
            $this->channel->wait();
        }
    }

    public function getQueueStats(): array
    {
        return [
            'main' => $this->getQueueInfo($this->mainQueue),
            'error' => $this->getQueueInfo($this->errorQueue),
        ];
    }

    public function close(): void
    {
        try {
            if (isset($this->channel) && $this->channel->is_open()) {
                $this->channel->close();
            }
        } catch (Throwable) {
        }

        try {
            if (isset($this->connection) && $this->connection->isConnected()) {
                $this->connection->close();
            }
        } catch (Throwable) {
        }
    }

    public function __destruct()
    {
        $this->close();
    }

    private function declareQueues(): void
    {
        $this->declareQueue($this->mainQueue);
        $this->declareQueue($this->errorQueue);
    }

    private function declareQueue(string $queueName): array
    {
        return $this->channel->queue_declare($queueName, false, true, false, false);
    }

    private function publishToQueue(string $queueName, array $message): void
    {
        $json = json_encode($message, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $amqpMessage = new AMQPMessage($json, [
            'content_type' => 'application/json',
            'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
        ]);

        $this->channel->basic_publish($amqpMessage, '', $queueName);
    }

    private function getQueueInfo(string $queueName): array
    {
        [, $messages, $consumers] = $this->declareQueue($queueName);

        return [
            'name' => $queueName,
            'messages' => (int) $messages,
            'consumers' => (int) $consumers,
        ];
    }
}
