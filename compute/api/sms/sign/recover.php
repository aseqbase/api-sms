<?php
$data = $data??[];
try{
$Contact = received("Signature") ?? "";
if (($Contact = preg_find("/^0?9\d{9}$/", $Contact)) && ($user = \_::$User->Get($Contact))) {
    $Signature = get($user, "Signature");
    $params = [
        "Contact" => $Contact,
        "Email" => get($user, "Email"),
        "Signature" => $Signature,
        "Target" => "form[action='/sign/recover']"
    ];
    $params = array_merge($data??[], $params);
    $isValid = compute("api/sms/pop-verification", $params);
    if ($isValid) {
        module("SignRecoverForm");
        $module = new \MiMFa\Module\SignRecoverForm();
        return load(\_::$User->RecoverHandlerPath . "?" . $module->TokenKey . "=" . urlencode(\_::$User->EncryptToken($module->TokenKey, $Signature)));
    } else
        return deliver(part("api/sms/verification", $params, false));
} else
    compute("sign/recover", $data, origin: -2);
}catch(\Exception $ex){
    deliverError($ex);
}