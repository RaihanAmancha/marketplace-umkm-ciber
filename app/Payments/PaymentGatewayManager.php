<?php

declare(strict_types=1);

namespace App\Payments;

use App\Payments\Contracts\PaymentGatewayInterface;
use App\Payments\Gateways\MidtransGateway;
use App\Payments\Gateways\QrisStaticGateway;
use App\Payments\Gateways\TripayGateway;
use App\Payments\Gateways\XenditGateway;
use Illuminate\Support\Manager;

/**
 * Resolves the configured payment gateway driver. Adding a new gateway only
 * requires a new driver class + a create method here.
 */
class PaymentGatewayManager extends Manager
{
    public function getDefaultDriver(): string
    {
        return (string) $this->config->get('payment.default', 'qris_static');
    }

    public function gateway(?string $name = null): PaymentGatewayInterface
    {
        /** @var PaymentGatewayInterface $driver */
        $driver = $this->driver($name);

        return $driver;
    }

    protected function createQrisStaticDriver(): PaymentGatewayInterface
    {
        return $this->container->make(QrisStaticGateway::class);
    }

    protected function createMidtransDriver(): PaymentGatewayInterface
    {
        return $this->container->make(MidtransGateway::class);
    }

    protected function createTripayDriver(): PaymentGatewayInterface
    {
        return $this->container->make(TripayGateway::class);
    }

    protected function createXenditDriver(): PaymentGatewayInterface
    {
        return $this->container->make(XenditGateway::class);
    }
}
