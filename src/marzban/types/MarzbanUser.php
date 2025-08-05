<?php

namespace HadiAj\V2rayPanels\marzban\types;

class Admin {

    public $username;
    public $is_sudo;
    public $telegram_id;
    public $discord_webhook;

}

class Inbounds {

    /**
     * 
     * @var array
     */
    public $vless;

    /**
     * 
     * @var array
     */
    public $vmess;

}

class VlmessProp {

    /**
     * 
     * @var string
     */
    public $id;

}

/**
 * @property VlmessProp $vless Description
 * @property VlmessProp $vmess Description
 */
class Proxies {
    
}

class MarzbanUser {

    /**
     * 
     * @var Proxies
     */
    public $proxies;

    /**
     * 
     * @var integer
     */
    public $expire;

    /**
     * 
     * @var integer
     */
    public $data_limit;

    /**
     * 
     * @var string 
     */
    public $data_limit_reset_strategy = 'no_reset';

    /**
     * 
     * @var Inbounds
     */
    public $inbounds;

    /**
     * @var string string
     */
    public $note;

    /**
     * 
     * @var string 
     */
    public $sub_updated_at;

    /**
     * 
     * @var string 
     */
    public $sub_last_user_agent;

    /**
     * 
     * @var string 
     */
    public $online_at;

    /**
     * 
     * @var integer 
     */
    public $on_hold_expire_duration = 0;

    /**
     * 
     * @var string 
     */
    public $on_hold_timeout;

    /**
     * 
     * @var string 
     */
    public $auto_delete_in_days;

    /**
     * 
     * @var string 
     */
    public $username;

    /**
     * 
     * @var string 
     */
    public $status = 'active';

    /**
     * 
     * @var string 
     */
    public $used_traffic;

    /**
     * 
     * @var string 
     */
    public $lifetime_used_traffic;

    /**
     * 
     * @var string 
     */
    public $created_at;

    /**
     * 
     * @var string 
     */
    public $links;

    /**
     * 
     * @var string 
     */
    public string $subscription_url;

    /**
     * 
     * @var Inbounds
     */
    public $excluded_inbounds;

    /**
     * 
     * @var Admin
     */
    public $admin;

}
