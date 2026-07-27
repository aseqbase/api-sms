<?php
$data = $data ?? [];
if(\_::$User->HasAccess()) return part("sign/dashboard", $data);
else return part("api/sms/sign/in", $data);