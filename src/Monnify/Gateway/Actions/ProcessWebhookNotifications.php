<?php

namespace GiveMonnify\Monnify\Gateway\Actions;

use GiveMonnify\Monnify\Gateway\MonnifyGateway;
use Exception;

class ProcessWebhookNotifications
{
    /**
     * @see https://monnify-docs.playground.monnify.com/docs/webhooks/event-types
     * @throws Exception
     */
    public function __invoke(object $request, MonnifyGateway $gateway)
    {
        if (empty($request->eventType) || empty($request->eventData)) {
            return;
        }

        $eventData = $request->eventData;
        $transactionReference = isset($eventData->transactionReference) ? sanitize_text_field((string) $eventData->transactionReference) : '';

        switch ($request->eventType) {
            case 'SUCCESSFUL_TRANSACTION':
                if ('' === $transactionReference) {
                    return;
                }

                $gateway->webhook->events->donationCompleted($transactionReference);

                break;
            case 'SUCCESSFUL_REFUND':
                if ('' === $transactionReference) {
                    return;
                }

                $message = sprintf(
                    /* translators: 1. Monnify transaction reference. 2. Monnify refund status. */
                    __('Donation refunded in Monnify for transaction reference: %1$s. Monnify refund status: %2$s', 'give-monnify-gateway'),
                    $transactionReference,
                    $eventData->refundStatus ?? ''
                );

                $gateway->webhook->events->donationRefunded($transactionReference, $message);

                break;
        }
    }
}
