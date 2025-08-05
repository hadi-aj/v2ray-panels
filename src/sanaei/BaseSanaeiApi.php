<?php

namespace HadiAj\V2rayPanels\sanaei;

use HadiAj\V2rayPanelssanaei\types\SanaeiResponse;
use Exception;
use GuzzleHttp\Client;
use function GuzzleHttp\json_decode;

/**
 * Description of SanaeiApi
 *
 * @author hadi
 */
class BaseSanaeiApi {

    /**
     * 
     * @var string
     */
    protected $url;

    /**
     * 
     * @var SanaeiResponse
     */
    private $response;

    /**
     * @var Client 
     */
    private $client;

    public function __construct($url, $user, $password)
    {
        $this->url = $url;
        $this->login($user, $password);
    }

    /**
     * 
     * @return SanaeiResponse
     */
    private function login($user, $password)
    {
        $this->client = new Client([
            'cookies' => true
        ]);

        return $this->post($this->url . '/login', [
                    'headers' => [
                        'Content-Type' => 'application/x-www-form-urlencoded',
                    ],
                    'form_params' => [
                        'username' => $user,
                        'password' => $password
                    ]
        ]);
    }

    /**
     * 
     * @param string $url
     * @param string $options
     * @return SanaeiResponse
     */
    protected function post($url, $options = [])
    {
        return $this->request('POST', $url, $options);
    }

    /**
     * 
     * @param string $url
     * @param string $options
     * @return SanaeiResponse
     */
    protected function get($url, $options = [])
    {
        return $this->request('GET', $url, $options);
    }

    public function getBody()
    {
        return $this->response->obj;
    }

    public function getMessage()
    {
        return $this->response->msg;
    }

    /**
     * 
     * @param string $method
     * @param string $url
     * @param string $options
     * @return SanaeiResponse
     */
    protected function request($method, $url, $options)
    {
        if (!$this->client) {
            throw new Exception('Error, Login first.');
        }

        $response = $this->client->request($method, $url, $options);

        if ($response && $response->getStatusCode() != 200) {
            throw new Exception('Connection Failed.');
        }

        $this->response = json_decode($response->getBody());
        return $this->response;
    }

}
