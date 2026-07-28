<?php
use MiMFa\Library\Script;
use MiMFa\Library\Struct;

(new Router())
    ->On("/api/sms/verification")
    ->Get(fn() => view("part", ["Name" => \_::$Address->UrlRoute, ...(receive() ?? [])]))
    ->Post(fn() => modal(part(\_::$Address->UrlRoute, receive(), false)))
    ->Put(function () {
        $received = receive();
        if (
            \_::$Joint->SMS->CheckVerification(
                get($received, "Contact"),
                get($received, "Email"),
                get($received, "Code")
            )
        ) {
            deliverSuccess(__("Success") . (
                Struct::Script(($t = receivePut("Target")) ? "_(" . Script::Convert($t) . ").show();submitForm(" . Script::Convert($t) . ");" : "reload();")
            ));
        } else
            deliverError("Invalid");
    })
    ->Patch(function () {
        $data = receive();
        $Contact = get($data, "Contact");
        $Email = get($data, "Email");
        if ($Contact && ($divClass = get($data, "Timer"))) {
            $timeBlocked = \_::$Joint->SMS->VerificationDelay($Contact, $Email);
            if (!$timeBlocked) {
                $res = \_::$Joint->SMS->SendVerification($Contact, $Email);
                if ($res === true)
                    $timeBlocked = \_::$Joint->SMS->VerificationDelay($Contact, $Email);
                else return deliverError($res);
            }
            deliver(Struct::Division(
                Struct::Span("A key code sent to '" . join(__(" 'and' "), [...($Contact ? [$Contact] : []), ...($Email ? [$Email] : [])]) . "' successfully!", null, ["class" => "be fore green"]) . Struct::$Break .
                Struct::Timer(
                    $timeBlocked / 1000,
                    0,
                    Script::Fill(
                        ".$divClass",
                        Struct::Button(
                            "Send Again",
                            "sendPatch('/api/sms/verification',{Contact:\"$Contact\", Email:\"$Email\", Timer:\"$divClass\"}, '.$divClass', (d,e)=>_('.$divClass').html(d??e));",
                            ["class" => "alt"]
                        ),
                    )
                ) . " " . __("remains to send again") . "...",
                ["class" => "$divClass be center"]
            ));
        } else
            deliverError("Something went wrong!");
    })
    ->On("/api/sms/.*")
    ->Get(fn ()=>view("part", ["Name"=>\_::$Address->UrlRoute, ...(receive() ?? [])]))
    ->Default(fn() => compute(\_::$Address->UrlRoute, receive()))
    //->On("/api/sms")
    //->Get(fn ()=>view("part", ["Name"=>"api/sms/verification", ...(receive() ?? [])]))
    ->Handle();