<?php
use MiMFa\Library\Struct;

$Success = pop($data, "Success");
$Error = pop($data, "Error");
$Contact = pop($data, "Contact");
$Email = pop($data, "Email");
$Code = pop($data, "Code");
$Title = pop($data, "Title")??"Verification";
$Description = pop($data, "Description")??(__("Please verify your '".__("phone number").($Email?__(" 'or' ").__("email address"):"")."'")."...");
$id = "_".getId(true);
$divClass = uniqid("sendcode_");

return modal(
    Struct::Style("
        .verification:has(form#$id){
            background-color:var(--back-color-special);
            color:var(--fore-color-special);
            padding:var(--size-2);
            max-width: 400px;
            gap:var(--size-0);
        }
        form#$id{
            display: grid;
            gap: var(--size-0);
            justify-content: space-around;
            align-items: center;
            align-content: stretch;
            margin-bottom:var(--size-0);
        }
        form#$id .field{
            width: 100%;
        }
        form#$id .field>.input{
            width: 100%;
        }
    ") .
    Struct::Container([
        ...($Title?[Struct::Heading($Title)]:[]),
        ...($Description?[Struct::Paragraph($Description)]:[]),
        Struct::Form(
            [
                Struct::HiddenInput("Contact", $Contact),
                Struct::HiddenInput("Email", $Email),
                ...loop($data, fn($v, $k) => Struct::HiddenInput($k, $v)),
                Struct::Field(
                    type: "Code",
                    key: "Code",
                    title: "Code",
                    attributes: [
                        "required" => true,
                        "class" => "be align center",
                        "inputmode" => "numeric",
                        "length" => \_::$Joint->SMS->VerificationLength,
                        "onpressEnter"=>"submitForm('form#$id')"
                    ]
                ),
                Struct::Button("Submit", "submitForm('form#$id')", ["class" => "main"]),
                Struct::Division("", ["class" => "$divClass be center"])
            ],
            "/api/sms/verification",
            ["id" => $id, "method" => "PUT"]
        ),
        Struct::Script("
        sendPatch('/api/sms/verification',{Contact:\"$Contact\", Email:\"$Email\", Timer:\"$divClass\"}, '.$divClass', (d,e)=>_('.$divClass').html(d??e));
        //_('form:has(form#$id)>:is(.field, .button, .fields, .buttons)').hide();
        handleForm('form#$id',
        " . ($Success ? "(data,err)=>{if(data||!err){ {$Success} } }" : "null") . ",
            " . ($Error ? "(data,err)=>{ {$Error} }" : "null") .
        "
        );
        _('input[name=\"Code\"]').focus();")
    ], ["class" => "verification"])
);