<?php

namespace App\RabbitMQ;

use PhpAmqpLib\Connection\AMQPConnectionFactory;
use PhpAmqpLib\Connection\AMQPConnectionConfig;
use Illuminate\Queue\Connectors\ConnectorInterface;
use VladimirYuldashev\LaravelQueueRabbitMQ\Queue\RabbitMQQueue;
use VladimirYuldashev\LaravelQueueRabbitMQ\Queue\QueueConfig;
use PhpAmqpLib\Connection\AbstractConnection;

class CustomConnector implements ConnectorInterface
{
    public function connect(array $config)
    {

        $hostConfig = $config['hosts'][0] ?? [];

        $connectionConfig = new AMQPConnectionConfig();
        $connectionConfig->setHost($hostConfig['host'] ?? '127.0.0.1');
        $connectionConfig->setPort($hostConfig['port'] ?? 5672);
        $connectionConfig->setUser($hostConfig['user'] ?? 'guest');
        $connectionConfig->setPassword($hostConfig['password'] ?? 'guest');
        $connectionConfig->setVhost($hostConfig['vhost'] ?? '/');
        $connectionConfig->setIsLazy(true);
    
        $factory = new AMQPConnectionFactory();
        $connection = $factory->create($connectionConfig);
    
        $queueConfig = new QueueConfig();
        $queueConfig->setQueue($config['queue'] ?? 'default');
        $queueConfig->setExchange($config['exchange'] ?? 'default'); // 👈 must be string
        $queueConfig->setExchangeRoutingKey($config['routing_key'] ?? 'default'); // 👈 must be strin

        // Pass QueueConfig and connection to RabbitMQQueue
        $rabbitmq_queue = new RabbitMQQueue(
            $queueConfig,
        );

        return $rabbitmq_queue->setConnection($connection);

    }
}

