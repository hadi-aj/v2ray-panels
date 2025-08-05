<?php

namespace HadiAj\V2rayPanels\marzban;

use HadiAj\V2rayPanels\marzban\types\MarzbanUser;

/**
 * Description of SanaeiApi
 *
 * @author hadi
 */
class MarzbanApi extends BaseMarzbanApi {

    /**
     * 
     * @param MarzbanUser $user
     * @return MarzbanUser
     */
    public function addUser($user)
    {
        return $this->post($this->url . '/api/user', [
                    'json' => (array) $user
        ]);
    }

    /**
     * 
     * @param string $username
     * @return MarzbanUser
     */
    public function getAllUsers($status = null)
    {
        return $this->get($this->url . '/api/users', ['query' => ['status' => $status]]);
    }

    /**
     * 
     * @param string $username
     * @return MarzbanUser
     */
    public function getUser($username)
    {
        return $this->get($this->url . '/api/user/' . $username);
    }

    /**
     * 
     * @param string $username
     * @param MarzbanUser $user
     * @return MarzbanUser
     */
    public function updateUser($username, $user)
    {
        return $this->put($this->url . '/api/user/' . $username, [
                    'json' => (array) $user
        ]);
    }

    /**
     * 
     * @param string $username
     * @return type
     */
    public function deleteUser($username)
    {
        return $this->delete($this->url . '/api/user/' . $username);
    }

}
