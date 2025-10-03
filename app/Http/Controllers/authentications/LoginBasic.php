<?php

namespace App\Http\Controllers\authentications;

use Illuminate\Routing\Controller as RoutingController;

class LoginBasic extends RoutingController
{
    /**
     * Index login untuk admin
     */
    public function indexAdmin()
    {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('content.authentications.auth-login-admin', [
            'pageConfigs' => $pageConfigs
        ]);
    }

    /**
     * Index login untuk user biasa
     */
    public function indexUser()
    {
        $pageConfigs = ['myLayout' => 'blank'];
        return view('content.authentications.auth-login-user', [
            'pageConfigs' => $pageConfigs
        ]);
    }
}