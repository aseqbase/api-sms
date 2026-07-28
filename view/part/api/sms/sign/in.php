<?php
use MiMFa\Library\Convert;
use \MiMFa\Library\Struct;

if (!\_::$Joint->SMS->ActiveSignIn) return error("Something went wrong!");

$data = $data ?? [];
if(\_::$User->HasAccess()) return part("sign/dashboard",$data);

$id = "_" . getId();
style("
    .in-quick{
        margin-top: var(--size-max);
        margin-bottom: var(--size-max);
    }
    :has(>.form#$id){
        display: flex;
        justify-content: center;
        align-content: center;
        align-items: center;
    }
    body>nav>.header{
        display:none !important;
    }
    .form#$id{
        background-color: var(--back-color);
        color: var(--fore-color);
        padding: var(--size-1) max(3vw, var(--size-3)) var(--size-5);
        max-width: fit-content;
        box-shadow: var(--shadow-1);
        border-radius: var(--radius-2);
    }
    :is(.form#$id, .form#$id>.heading){
        text-align:center;
        width:100%;
    }
    .form#$id>.button{
        border-radius: var(--radius-2);
        margin-bottom: var(--size-2);
    }
    .form#$id>.field{
        text-align:start;
        margin:var(--size-0) 0px;
    }
    .form#$id>.field>.label{
        margin-inline-end: var(--size-0);
    }
    .form#$id>.field>.input{
        box-shadow: var(--shadow-2);
        border: var(--border-2) var(--back-color-5);
        width: -webkit-fill-available;
        width: 100%;
    }
    .form#$id>.buttons{
        text-align:start;
        margin-top: var(--size-2);
    }
    .form#$id>.buttons>*{
        display:block;
    }
        
    .form#$id :is(a, a:visited){
        color: var(--back-color-5);
    }
    .form#$id .breakline>.button{
        aspect-ratio: 1;
        border: var(--border-1) #8883;
        border-radius: var(--radius-2);
        box-shadow: var(--shadow-3);
    }
");
$scope = (\_::$Joint->SMS->MinimumContactLength-2).",".(\_::$Joint->SMS->MaximumContactLength-2);
response(
    Struct::Form(
        [
            ...(\_::$Joint->SMS->SignInHeader?[__(Convert::FromDynamicString(\_::$Joint->SMS->SignInHeader))]:[]),
            Struct::HiddenInput("Target", ".form#$id"),
            Struct::Field(
                type: "/^09\d{{$scope}}$/",
                key: "Contact",
                title: "Mobile",
                attributes: [
                    "class" => "be align left",
                    "inputmode" => "numeric",
                    "placeholder" => "09".str_repeat("x", \_::$Joint->SMS->MaximumContactLength-2),
                    "required" => true,
                    "oninput" => "
                        if(this.value?.match(/^09\d{{$scope}}$/i)) _('.form#$id .submitbutton').removeAttr('disabled');
                        else _('.form#$id .submitbutton').addAttr('disabled');
                    "
                ]
            ),
            Struct::SubmitButton("Receive 'Verification Code'", null, ["class" => "be wide main", "disabled"=>"disabled"]),
            ...(\_::$Joint->SMS->SignInFooter?[__(Convert::FromDynamicString(\_::$Joint->SMS->SignInFooter))]:[]),
            Struct::Box([
                Struct::Link("'Register' by 'phone'", get($data, "SignUpPath")??"/sign/up-quick"),
                Struct::Link("'Sign in' by `'user name' and 'password'`", get($data, "SignInPath")??"/sign/in"),
                Struct::Link("'Register' by `'whole' 'information'`", "/sign/up")
            ], ["class" => "buttons"])
        ],
        "/api/sms/sign/in",
        [
            "Id" => $id,
            "method" => "POST",
            "interaction" => true,
            "class" => "in-quick",
            "data-aos" => "fade-left"
        ]
    )
);