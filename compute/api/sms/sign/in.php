<?php
if (!\_::$Joint->SMS->ActiveSignIn) return deliverError("Something went wrong!");
try {
    $data = $data ?? [];
    $contact = get($data, "Contact") ?? "";
    if (!\_::$Joint->SMS->ValidateContact($contact))
        return deliverError("Your 'phone' is not true!");
    else {
        $signarure = \_::$User->DataTable->SelectValue("Signature", "Contact=:Contact", [":Contact" => $contact]);
        if (!$signarure) return deliverError("You are not registered before!");
        if (\_::$Joint->SMS->PopVerification($contact, get($data, "Email"), get($data, "Code"))) {
            if (
                \_::$User->SignIn($signarure)
                // \_::$User->SignInOrSignUp(
                //     signature: $signarure = $signarure ?: $contact,
                //     contact: $contact,
                //     status: \_::$User->ActiveStatus
                // )
            ) {
                //\_::$User->SignIn($signarure);
                return load(\_::$Address->Url);
            } else
                deliverError("Something went wrong!");
        } else
            return deliver(part("api/sms/verification", $data, false));
    }
} catch (\Exception $ex) {
    deliverError($ex);
}