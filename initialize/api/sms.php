<?php
plugin("SMS");
\_::$Joint->SMS = new MiMFa\Plugin\SMS();
\_::$User->InHandlerPath = "/sign/in-quick";
\_::$User->UpHandlerPath = "/sign/up-quick";
if (\_::$User->HasAccess(\_::$User->AdminAccess) && isset(\_::$Front->AdminMenus["Administrator"])) {
    if (!isset(\_::$Front->AdminMenus["Administrator-API"]))
        \_::$Front->AdminMenus["Administrator-API"] = array(
            "Name" => "APIs",
            "Access" => \_::$User->SuperAccess,
            "Description" => "To manage all the 'APIs'",
            "Image" => "plug",
            "Items" => []
        );
    \_::$Front->AdminMenus["Administrator-API"]["Items"]["Administrator-API-SMS"] = array(
        "Name" => "SMS API",
        "Path" => "/administrator/api/sms",
        "Access" => \_::$User->SuperAccess,
        "Description" => "To manage the 'SMS API account'",
        "Image" => "message"
    );
}