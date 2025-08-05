<?php

namespace HadiAj\V2rayPanels\sanaei;

use HadiAj\V2rayPanelssanaei\types\SanaeiClient;
use HadiAj\V2rayPanelssanaei\types\SanaeiClientInfo;
use HadiAj\V2rayPanelssanaei\types\SanaeiGetInbounds;
use function GuzzleHttp\json_encode;

/**
 * Description of SanaeiApi
 *
 * @author hadi
 */
class SanaeiApi extends BaseSanaeiApi {

    /**
     * 
     * @param integer $inboundId
     * @param SanaeiClient[] $clients
     * @return boolean
     */
    public function addClients($inboundId, $clients)
    {

        $clientsString = json_encode($clients);

        $response = $this->post($this->url . '/panel/api/inbounds/addClient', [
            'json' => [
                'id' => (int) $inboundId,
                'settings' => '{"clients":' . $clientsString . '}'
            ]
        ]);

        return $response->success;
    }

    /**
     * 
     * @param integer $inboundId
     * @param SanaeiClient $client
     * @return boolean
     */
    public function updateClient($inboundId, $client)
    {
        $clientString = json_encode($client);

        $response = $this->post($this->url . '/panel/api/inbounds/updateClient/' . $client->id, [
            'json' => [
                'id' => (int) $inboundId,
                'settings' => '{"clients":[' . $clientString . ']}'
            ]
        ]);

        return $response->success;
    }

    /**
     * 
     * @param integer $inboundId
     * @param string $uuid
     * @return boolean
     */
    public function delClient($inboundId, $uuid)
    {
        $inboundIdInt = (int) $inboundId;
        $response = $this->post($this->url . "/panel/api/inbounds/{$inboundIdInt}/delClient/{$uuid}");
        return $response->success;
    }

    /**
     * 
     * @param integer $inboundId
     * @param SanaeiClient $client
     * @return SanaeiGetInbounds[]
     */
    public function getInbounds()
    {
        $response = $this->get($this->url . '/panel/api/inbounds/list');
        return $response->obj;
    }

    /**
     * 
     * @param string $id
     * @return SanaeiClientInfo
     */
    public function getClientTraffics($id)
    {
        $response = $this->get($this->url . '/panel/api/inbounds/getClientTrafficsById/' . $id);
        return $response->obj[0];
    }

}
