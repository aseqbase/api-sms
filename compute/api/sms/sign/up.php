<?php
if (!\_::$Joint->SMS->ActiveSignUp)
    return deliverError("Something went wrong!") && false;
if (\_::$User->HasAccess())
    return deliverRedirect("You are logged in!", \_::$User->DashboardHandlerPath) && true;
try {
    $data = $data ?? [];
    $contact = get($data, "Contact");
    if (!\_::$Joint->SMS->ValidateContact($contact))
        return deliverError("Your 'phone' is not true!") && false;
    $email = get($data, "Email") ?: \_::$User->GenerateEmail(fake: true);
    $password = get($data, "Password");
    $passwordC = get($data, "PasswordConfirmation");
    if (!$password || $password !== $passwordC)
        return deliverError('New password and confirm password does not match!') && false;
    $signature = \_::$User->DataTable->SelectValue("Signature", "Contact=:Contact", [":Contact" => $contact]);
    if ($signature) {
        if ($res = \_::$User->SignIn($signature, $password))
           return deliverRedirect(MiMFa\Library\Struct::Success("You created an account before!"), \_::$User->DashboardHandlerPath) && true;
        else return deliverError("You created an account before!") && true;
    }
    $signature = $contact ?: $email;
    $name = get($data, "Name");
    $url = get($data, "Next") ?: get($data, "Previous");
    // There is enough data to sign up
    if (\_::$Joint->SMS->PopVerification($contact, $email, get($data, "Code"))) {
        if (
            \_::$User->SignUp(
                $signature,
                $password,
                email: $email,
                name: $name,
                contact: $contact,
                status: \_::$User->ActiveStatus
            ) !== false
        ) {
            //$status = \_::$User->GetValue("Status", $signature);
            //\_::$User->Set(["Contact" => $contact, "Status" => \_::$User->ActiveStatus], $signature);
            // if ($status != 1)
            //     \_::$User->SignIn($signature);
            return deliverRedirect(
                MiMFa\Library\Struct::Success("Dear '" . \_::$User->TemporaryName . "', Your account activated successfully!"),
                $url ?: \_::$User->DashboardHandlerPath
            ) && true;
        } else return deliverError("You can not 'create an account' by these 'information'") && false;
    } else
        return deliver(part("api/sms/verification", $data, false));
} catch (\Exception $ex) {
    return deliverError($ex) && false;
}