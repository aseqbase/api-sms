<?php
$data = $data??[];
try {
    $Contact = received("Contact") ?? "";
    if ($Contact = preg_find("/^0?9\d{9}$/", $Contact)) {
        $params = [
            "Contact" => $Contact,
            "Target" => received("Target")
        ];
        $isValid = compute("api/sms/pop-verification", $params);
        if ($isValid) {
            $signarure = \_::$User->DataTable->SelectValue("Signature", "Contact=:Contact", [":Contact" => $Contact]);
            if (
                \_::$User->SignInOrSignUp(
                    signature: $signarure = $signarure ?: $Contact,
                    contact: $Contact,
                    status: \_::$User->ActiveStatus
                )
            ) {
                \_::$User->SignIn($signarure);
                return load(in_array(\_::$Address->UrlResource, ["in-quick", "home", ""])?\_::$User->DashboardHandlerPath:\_::$Address->Url);
            } else
                deliverError("Something went wrong!");
        } else return deliver(part("api/sms/verification", $params, false));
    } else
        compute("sign/recover", $data, origin: -2);
} catch (\Exception $ex) {
    deliverError($ex);
}