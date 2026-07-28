<?php
plugin("SMS");
\_::$Joint->SMS = new MiMFa\Plugin\SMS();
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
if (\_::$Joint->SMS->Active) {
    if (\_::$Joint->SMS->ActiveSignIn)
        \_::$User->InHandlerPath = "/sign/in-quick";
    if (\_::$Joint->SMS->ActiveSignUp)
        \_::$User->UpHandlerPath = "/sign/up-quick";
}