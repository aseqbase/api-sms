<?php
use MiMFa\Library\Struct;
use MiMFa\Module\SignUpForm;

if (!\_::$Joint->SMS->ActiveSignUp) return error("Something went wrong!");

$data = $data ?? [];
if (\_::$User->HasAccess())
    return part("sign/dashboard", $data);

$data = compute("port/decode", receiveGet());
$prev = pop($data, "previous");
$nId = get($data, "NationalId");
$nId = $nId ? preg_find("/\d+/", $nId) : null;
$phoneOrEmail = get($data, "Phone") ?? get($data, "Email");
$name = get($data, "Name");

module("SignUpForm");
$signForm = new SignUpForm();
if ($data) set($signForm, $data);

$header = null;
if (get($data, "AllowHeader") !== false) {
    module("PrePage");
    $header = new MiMFa\Module\PrePage();
    $header["Style"] = "padding-bottom: var(--size-0);";
    $header->Title = "Create an account";
    $header->Image = "user-plus";
}

response(
    Struct::Style("
        .sign-up-page{
            display: flex;
            align-content: center;
            justify-content: center;
            align-items: center;
            gap: var(--size-0);
        }
        .sign-up-page>.form{
            font-size: var(--size-1);
            width: 700px;
            max-width: 90vmin;
            display: flex;
            align-content: stretch;
            flex-wrap: wrap;
            flex-direction: column;
            gap: var(--size-0);
            background-color: var(--back-color);
            color: var(--fore-color);
            padding: var(--size-1) max(3vw, var(--size-3)) var(--size-5);
            box-shadow: var(--shadow-1);
            border-radius: var(--radius-2);
        }
        .sign-up-page>.form .field{
            display: grid;
        }
        .sign-up-page>.form .field .label{
            display: flex;
            opacity: 0.7;
            gap: var(--size-0);
        }
        .sign-up-page>.form .field:hover .label{
            opacity: 1;
        }
        .sign-up-page>.form .field>.input{
            font-size: var(--size-2);
            width: 100%;
            padding: calc(var(--size-0) / 2) var(--size-0);
        }
        .sign-up-page>.form .section{
            gap: var(--size-0);
        }
        .sign-up-page>.form .button{
            display: inline-block;
            width: fit-content;
        }
    ") .
    Struct::Division(
        Struct::Form(
            [
                ...($header?[$header->Handle()]:[]),
                Struct::HiddenInput("Previous", $prev),
                Struct::HiddenInput("Next", $prev),
                Struct::Field(
                    type: "text",
                    key: "Name",
                    title: "Full Name",
                    value: $name,
                    attributes: [
                        "required" => true,
                        "Placeholder" => "Enter your 'full name'"
                    ]
                ),
                Struct::Field(
                    type: "/^(((\+\d{1,3})|(0))9\d{9})|([A-z0-9\-\.\_]+\@([A-z0-9\-\_]+\.[A-z0-9\-\_]+)+)$/",
                    key: "Signature",
                    title: "Phone",
                    value: $phoneOrEmail,
                    attributes: [
                        "required" => true,
                        "Placeholder" => "Enter your 'mobile number'",
                        "class" => "be align left"
                    ]
                ),
                Struct::Field(
                    type: "password",
                    key: "Password",
                    title: "Password",
                    value: null,
                    attributes: [
                        "required" => true,
                        "Placeholder" => "Enter your password",
                        "onblur" => "
                                    if(!this.value.match({$signForm->PasswordPattern})) {
                                        Struct.error(" . \MiMFa\Library\Script::Convert($signForm->PasswordTip) . ";
                                        this.value = '';
                                    }",
                        "class" => "be align left"
                    ]
                ),
                Struct::Field(
                    type: "password",
                    key: "PasswordConfirmation",
                    title: "Password Confirmation",
                    value: null,
                    attributes: [
                        "required" => true,
                        "Placeholder" => $signForm->PasswordConfirmationPlaceHolder,
                        "class" => "be align left"
                    ]
                ),
                Struct::Section(
                    ($prev ? Struct::Button("< Previous step", $prev) : "") .
                    Struct::ResetButton() .
                    Struct::SubmitButton(value: "Sign Up", attributes: ["class" => "main"])
                ),
                Struct::Link($signForm->SignInLabel, get($data, "SignInPath") ?? "/sign/in-quick")
            ],
            "/api/sms/sign/up",
            attributes: [
                "method" => "POST",
                "data-aos" => "fade-right",
                "data-aos-offset" => "1"
            ]
        ),
        attributes: ["class" => "sign-up-page"]
    ) .
    Struct::Script("handleForm('.sign-up-page form');")
);