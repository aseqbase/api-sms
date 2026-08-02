<?php
use MiMFa\Library\Script;

if (\_::$User->HasAccess())
    return deliverRedirect("You are logged in!", \_::$User->DashboardHandlerPath);

if (!\_::$Joint->SMS->ActiveSignUp) return deliverError("Something went wrong!");
$data = $data ?? [];
$received = receivePost();
$name = get($received, "Name");
$contact = get($received, "Signature");
$email = \_::$User->GenerateEmail(fake: true);
if (!\_::$Joint->SMS->ValidateContact($contact)) return deliverError("Your 'phone' is not true!");
$signature = $contact ?: $email;
$password = get($received, "Password");
$passwordC = get($received, "PasswordConfirmation");
$url = get($received, "Next") ?? get($received, "Previous");
// There is enough data to sign in
if (
    isValid($password)
    && isValid($name)
    && $password === $passwordC
) {
    // The user account is not active yet
    return part("api/sms/verification", [
        "Contact" => $contact,
        "Success" => Script::Convert(
            function ($signature, $contact, $password, $email, $name, $url) {
                if (
                    \_::$User->SignInOrSignUp(
                        $signature,
                        $password,
                        email: $email,
                        name: $name,
                        contact: $contact
                    ) !== false
                ) {
                    //$status = \_::$User->GetValue("Status", $signature);
                    \_::$User->Set(["Contact" => $contact, "Status" => \_::$User->ActiveStatus], $signature);
                    // if ($status != 1)
                    //     \_::$User->SignIn($signature);
                    deliverRedirect(
                        MiMFa\Library\Struct::Success("Dear '" . \_::$User->TemporaryName . "', Your account activated successfully!"),
                        $url ?? \_::$User->DashboardHandlerPath
                    );
                } elseif (isValid($password))
                    if ($res = \_::$User->SignIn($signature, $password)) {
                        deliverRedirect(MiMFa\Library\Struct::Success("Your created an account before!"), \_::$User->DashboardHandlerPath);
                        return true;
                    } elseif ($res !== false) {
                        deliverRedirect(MiMFa\Library\Struct::Warning("This account is not active yet!"), \_::$User->ActiveHandlerPath . "?signature=$signature" . (\_::$Address->UrlQuery ? "&" . \_::$Address->UrlQuery : ""));
                        return null;
                    }
                deliverError("Try again later");
            },
            $signature,
            $contact,
            $password,
            $email,
            $name,
            $url
        )
    ]);
}
return deliverError("You can not 'create an account' by these 'information'");