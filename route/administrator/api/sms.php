<?php
auth(\_::$User->SuperAccess);
$data = $data ?? [];
$routeHandler = function ($data) {
    return \MiMFa\Library\Revise::ToString(\_::$Joint->SMS);
};
(new Router())
    ->Get(function () use ($routeHandler) {
        (\_::$Front->AdminView)($routeHandler, [
            "Image" => "message",
            "Title" => "'SMS API' Managements"
        ]);
    })
    ->Default(fn() => response($routeHandler($data)))
    ->Handle();