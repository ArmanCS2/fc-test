<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Client;

/**
 * VAS proxy callbacks (Pardis / profc.ir) — parity with Cake2.
 */
class PardisavalsController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['mo', 'charge', 'delivery', 'notification']);
        $this->autoRender = false;
    }

    public function mo()
    {
        $params = $this->normalizeQuery([
            'Address'   => 'address',
            'Shortcode' => 'shortcode',
            'Message'   => 'message',
            'MOId'      => 'moid',
        ]);
        $this->response = $this->response->withStringBody($this->forwardPost('http://www.profc.ir/Vasclientmessages/MO', $params));
    }

    public function charge()
    {
        $params = $this->normalizeQuery([
            'Mobile'          => 'mobile',
            'shortCode'       => 'shortcode',
            'chargeCode'      => 'chargecode',
            'TransactionDate' => 'transactiondate',
            'TransactionID'   => 'transactionid',
        ]);
        $this->response = $this->response->withStringBody($this->forwardPost('http://www.profc.ir/banks/vasCharge', $params));
    }

    public function delivery()
    {
        $params = $this->normalizeQuery([
            'Status'       => 'status',
            'PardisId'     => 'pardisid',
            'ErrorMessage' => 'errormessage',
        ]);
        $this->response = $this->response->withStringBody($this->forwardPost('http://www.profc.ir/Vasservermessages/delivery', $params));
    }

    public function notification()
    {
        $params = $this->normalizeQuery([
            'Address'           => 'address',
            'ServiceID'         => 'serviceid',
            'SubUnsubMOMessage' => 'subunsubmomessage',
            'EventID'           => 'eventid',
            'OldStatus'         => 'oldstatus',
            'NewStatus'         => 'newstatus',
        ]);
        $this->response = $this->response->withStringBody($this->forwardPost('http://www.profc.ir/Vassubscriptions/Notification', $params));
    }

    private function normalizeQuery(array $map): array
    {
        $query = array_change_key_case($this->request->getQueryParams(), CASE_LOWER);
        $out = [];
        foreach ($map as $target => $source) {
            $out[$target] = $query[$source] ?? '';
        }

        return $out;
    }

    private function forwardPost(string $url, array $data): string
    {
        $client = new Client(['timeout' => 30]);
        $response = $client->post($url, http_build_query($data), [
            'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
        ]);

        return (string)$response->getBody();
    }
}
