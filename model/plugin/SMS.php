<?php
namespace MiMFa\Plugin;
use MiMFa\Library\Contact;
use MiMFa\Library\Convert;

library("Contact");
class SMS extends \MiMFa\Library\Revise
{
    /**
     * @field boolean
     */
    public $Active = true;
    /**
     * @category Send
     * @field url
     */
    public $SendPath = "/post/SendSMS";
    /**
     * @category Send
     * @field select
     * @options {"":"Default", "POST":"Post", "GET":"Get"}
     */
    public $SendMethod = "";
    /**
     * A default pattern for replacing by a collection of parameters
     * @category Send
     * @field string
     */
    public $SendPattern = "";
    /**
     * @category Send
     * @field pairs
     */
    public $SendAttributes = [];
    /**
     * @category Send
     * @field string
     */
    public $SendingFailedMessage = "Could not 'send' the 'message'!";
    /**
     * @category Send
     * @field select
     * @options {"":"Not send", "Anyway":"Aside", "Succeed":"If SMS is sent", "Failed":"If SMS is not sent"}
     */
    public $SendEmailState = "Aside";
    /**
     * @category Send
     * @field select
     * @options {"json_encode":"JSON Encoder", "http_build_query":"HTTP Query Builder"}
     */
    public $SendDataConvertor = "json_encode";

    /**
     * @category Request
     * @field string
     */
    public $DefaultContactCode = "+1";
    /**
     * @category Request
     * @field int
     */
    public $MinimumContactLength = 11;
    /**
     * @category Request
     * @field int
     */
    public $MaximumContactLength = 11;
    /**
     * @category Request
     * @field boolean
     */
    public $Translation = true;
    /**
     * @category Request
     * @field string
     */
    public $ItemsSeparator = ";";
    /**
     * @category Request
     * @field string
     */
    public $UserNameKey = "username";
    /**
     * @category Request
     * @field string
     */
    public $PasswordKey = "password";
    /**
     * @category Request
     * @field string
     */
    public $FromKey = "from";
    /**
     * @category Request
     * @field string
     */
    public $ToKey = "to";
    /**
     * @category Request
     * @field string
     */
    public $MessageKey = "message";
    /**
     * @category Request
     * @field string
     */
    public $CountKey = "count";

    /**
     * @category Response
     * @field pairs
     */
    public $SucceedResponse = ["RetStatus" => 1, "RecId" => "/\d{10,}/i"];
    /**
     * @category Response
     * @field pairs
     */
    public $FailedResponse = ["RecId" => "/-?\d{0,9}/i"];

    /**
     * @category Verification
     * @field url
     */
    public $VerificationPath = "";
    /**
     * @category Verification
     * @field string
     */
    public $VerificationMessage = "Dear '{User}', your code is:\n'{Code}'\nKeep it secret\n'{Host}'";
    /**
     * @category Verification
     * @field int
     */
    public $VerificationLength = 6;
    /**
     * @category Verification
     * @field int
     */
    public $VerificationTimeout = 120000;
    /**
     * @category Verification
     * @field int
     */
    public $VerificationPermanence = 600000;
    /**
     * @category Verification
     * @field pairs
     */
    public $VerificationAttributes = [];
    /**
     * @category Verification
     * @field select
     * @options {"json_encode":"JSON Encoder", "http_build_query":"HTTP Query Builder"}
     */
    public $VerificationDataConvertor = "json_encode";

    /**
     * @category SignIn
     * @field boolean
     */
    public $ActiveSignIn = true;
    /**
     * @category SignIn
     * @field string
     */
    public $SignInHeader = "<h3 class='be center'>Sign In</h3>";
    /**
     * @category SignIn
     * @field string
     */
    public $SignInFooter = "Sign in means accepting our terms and policies";

    /**
     * @category SignUp
     * @field boolean
     */
    public $ActiveSignUp = true;
    /**
     * @category SignUp
     * @field string
     */
    public $SignUpHeader = "<h3 class='be center'>Sign Up</h3>";
    /**
     * @category SignUp
     * @field string
     */
    public $SignUpFooter = "Your sign up means accepting \"{Host}`s\" terms and policies";

    /**
     * @category Connection
     * @field url
     */
    public $BaseAPI = "";
    /**
     * @category Connection
     * @field select
     * @options {"POST":"Post", "GET":"Get"}
     */
    public $Method = "POST";
    /**
     * @category Connection
     * @field boolean
     */
    public $Secure = false;
    /**
     * @category Connection
     * @field int
     */
    public $Timeout = 60;
    /**
     * @category Connection
     * @field array<string>
     */
    public array|null $Headers = ["Content-Type: application/json"];


    /**
     * @category Security
     * @field string
     */
    public $Identifier = "";
    /**
     * @category Security
     * @field string
     */
    public $Username = "";
    /**
     * @category Security
     * @field password
     */
    public $Password = "";


    public function GetMessenger($identifier = null): Contact
    {
        $contact = new Contact(
            ($identifier ?? $this->Identifier) . "",
            $this->BaseAPI . "",
            $this->Username . "",
            $this->Password . ""
        );

        $contact->Method = $this->Method;
        $contact->Secure = $this->Secure;
        $contact->Timeout = $this->Timeout;
        $contact->Headers = $this->Headers;

        $contact->FromKey = $this->FromKey;
        $contact->ToKey = $this->ToKey;
        $contact->TextKey = $this->MessageKey;
        $contact->UserNameKey = $this->UserNameKey;
        $contact->PasswordKey = $this->PasswordKey;
        $contact->CountKey = $this->CountKey;
        return $contact;
    }

    /**
     * To send a $message to the specified $contact
     * @param mixed $contact
     * @param mixed $message
     * @param mixed $replacements Replacements parameters
     * @throws \Exception If could not to send the message
     */
    public function Send($message = null, $contact = null, $email = null, $replacements = [], $attributes = [], $identifier = null, $path = null, $dataConvertor = null)
    {
        $contact = $this->ValidateContact($contact);
        $email = isEmail($email) ? $email : null;
        if (!($contact || $email) || !$message)
            return false;

        $pattern = $this->SendPattern;
        if (is_array($message))
            if (array_key_first($message) === 0)
                $pattern = join($this->ItemsSeparator, loop($message, fn($v) => __(Convert::FromDynamicString("$v", $replacements), translating: $this->Translation)));
            else
                loop($message, fn($v, $k) => $pattern = str_replace($k, __(Convert::FromDynamicString("$v", $replacements), translating: $this->Translation), $pattern));
        $message = is_array($message) ? $pattern : __(Convert::FromDynamicString($message, $replacements), translating: $this->Translation);

        $res = false;
        try {
            if ($contact) {
                $messenger = $this->GetMessenger($identifier);
                $messenger->DataConvertor = $dataConvertor ?: $this->SendDataConvertor;
                $result = Convert::FromJson(
                    $messenger->Send(
                        $contact . "",
                        $message . "",
                        $path ?: $this->SendPath,
                        $attributes ?: $this->SendAttributes
                    )
                );
                if (is_int($result) || (graphOr($result, $this->SucceedResponse) && !graphOr($result, $this->FailedResponse)))
                    $res = true;
                else
                    $res = ltrim(join(" ", loop($result, fn($v, $k) => $v === null ? __(Convert::FromDynamicString(get($result, $k), $replacements)) : Convert::FromDynamicString($v, $replacements))) . "\n" . __($this->SendingFailedMessage));
            }
        } catch (\Exception $ex) {
            $res = $ex->getMessage();
        }
        if ($this->SendEmailState) {
            if ($this->SendEmailState === "Anyway" || (!$res && $this->SendEmailState === "Failed") || ($res && $this->SendEmailState === "Succeed"))
                try {
                    if ($email)
                        $res = Contact::SendEmail(\_::$Front->SenderEmail, $email, __(\_::$Front->Name) . ": " . __("Message"), $res ?: $message) ? true : $res;
                } catch (\Exception $ex) {
                    $res = $ex->getMessage();
                }
        }
        return $res;
    }

    public function ValidateContact($contact = null)
    {
        $contact = $contact ?? \_::$User->GetValue("Contact");
        if (!$contact)
            return null;
        $scope = ($this->MinimumContactLength - 2) . "," . ($this->MaximumContactLength - 2);
        $contact = preg_replace("/[^\d\+]/", "", $contact . "");
        $contact = preg_replace("/^9(?=\d{{$scope}}$)/", $this->DefaultContactCode . "9", $contact);
        $contact = preg_replace("/^\+\d{1,3}9(?=\d{{$scope}}$)/", "09", $contact);
        $testContact = preg_replace("/(^9(?=\d{{$scope}}$))|(^\+\d{1,3}9(?=\d{{$scope}}$))|(^00\d{1,3}9(?=\d{{$scope}}$))/", "09", $contact);
        $l = strlen("$testContact");
        if ($l < $this->MinimumContactLength || $l > $this->MaximumContactLength)
            return null;
        return $contact;
    }
    public function VerificationDelay($contact = null, $email = null)
    {
        $contact = $this->ValidateContact($contact);
        $email = isEmail($email) ? $email : null;
        if (!$contact && !$email)
            return true;

        $timeoutKey = "send-code";
        $timeBlocked = getTimer($timeoutKey) ?? 0;
        if (getSecret($this->GetVerificationKey($contact, $email)))
            return $timeBlocked;
        return false;
    }
    public function SendVerification($contact = null, $email = null, $message = null)
    {
        $contact = $this->ValidateContact($contact);
        $email = isEmail($email) ? $email : null;
        if (!$contact && !$email)
            return false;

        $timeout = $this->VerificationTimeout;
        $timeoutKey = "send-code";

        // Keep the configured OTP length within the safe integer range and use a
        // cryptographically secure generator for authentication codes.
        $length = max(1, min(18, (int)$this->VerificationLength));
        $Code = random_int(10 ** ($length - 1), (10 ** $length) - 1);

        $res = $this->Send(
            $message ?? $this->VerificationMessage,
            $contact,
            $email,
            ["{Code}" => $Code],
            $this->VerificationAttributes ? $this->VerificationAttributes : [],
            path: $this->VerificationPath,
            dataConvertor:$this->VerificationDataConvertor
        );
        if ($res === true) {
            setTimer($timeout, $timeoutKey);
            setSecret($this->GetVerificationKey($contact, $email), $Code, $timeout);
        }
        return $res;
    }
    public function CheckVerification($contact = null, $email = null, $code = null)
    {
        $contact = $this->ValidateContact($contact);
        $email = isEmail($email) ? $email : null;
        if (!$contact && !$email)
            return false;

        $CC = $this->GetVerificationKey($contact, $email);
        $CS = getSecret($CC);
        if ($CC === $CS || ($code && ("$code" === "$CS")))
            return setSecret($CC, $CC, $this->VerificationPermanence) && true;
        return false;
    }
    public function PopVerification($contact = null, $email = null, $code = null)
    {
        $contact = $this->ValidateContact($contact);
        $email = isEmail($email) ? $email : null;
        if (!$contact && !$email)
            return false;

        $CC = $this->GetVerificationKey($contact, $email);
        $CS = getSecret($CC);
        if ($CC === $CS || ($code && ("$code" === "$CS"))) {
            popSecret($CC);
            return true;
        }
        return false;
    }

    public function GetVerificationKey($contact = null, $email = null)
    {
        $contact = $this->ValidateContact($contact);
        $email = isEmail($email) ? $email : null;
        if (!$contact && !$email)
            return false;
        return getClientCode($contact . " " . $email);
    }
    public function GetVerificationCode($contact = null, $email = null)
    {
        $contact = $this->ValidateContact($contact);
        $email = isEmail($email) ? $email : null;
        if (!$contact && !$email)
            return false;
        return getSecret($this->GetVerificationKey($contact, $email));
    }
}