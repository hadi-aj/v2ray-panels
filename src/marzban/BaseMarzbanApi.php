<?php

namespace HadiAj\V2rayPanels\marzban;

use Exception;
use GuzzleHttp\Client;
use function GuzzleHttp\json_decode;

/**
 * Description of SanaeiApi
 *
 * @author hadi
 */
class BaseMarzbanApi {

    private $bearer_token;

    /**
     * 
     * @var string
     */
    public $proxy;
    
    /**
     * 
     * @var string
     */
    protected $url;

    /**
     * @var Client 
     */
    private $client;

    public function __construct($url, $user, $password)
    {
        $this->url = $url;
        $this->login($user, $password);
    }

    private function login($user, $password)
    {
        $this->client = new Client();

        $r = $this->post($this->url . '/api/admin/token', [
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
            'form_params' => [
                'username' => $user,
                'password' => $password
            ]
        ]);

        $this->bearer_token = $r->access_token;
    }

    /**
     * 
     * @param string $url
     * @param string $options
     */
    protected function post($url, $options = [])
    {
        return $this->request('POST', $url, $options);
    }

    /**
     * 
     * @param string $url
     * @param string $options
     */
    protected function get($url, $options = [])
    {
        return $this->request('GET', $url, $options);
    }

    /**
     * 
     * @param string $url
     * @param string $options
     */
    protected function put($url, $options = [])
    {
        return $this->request('PUT', $url, $options);
    }

    /**
     * 
     * @param string $url
     * @param string $options
     */
    protected function delete($url, $options = [])
    {
        return $this->request('DELETE', $url, $options);
    }

    /**
     * 
     * @param string $method
     * @param string $url
     * @param string $options
     */
    protected function request($method, $url, $options)
    {
        if ($this->proxy) {
            $options = array_merge($options, ['proxy' => $this->proxy]);
        }
        
        if (!$this->client) {
            throw new Exception('Error, Login first.');
        }

        if ($this->bearer_token) {
            $options['headers'] = [
                'Authorization' => 'Bearer ' . $this->bearer_token,
                'Accept' => 'application/json',
            ];
        }

        $response = $this->client->request($method, $url, $options);

        return json_decode($response->getBody());
    }

}
