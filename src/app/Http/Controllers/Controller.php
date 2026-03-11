<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function goodFlash(string $message)
    {
        session()->flash('good_flash', $message);
    }

    public function badFlash(string $message)
    {
        session()->flash('bad_flash', $message);
    }

    public function serverErrorFlash()
    {
        session()->flash('bad_flash', 'サーバーエラーが発生しました。管理人にお問い合わせください。');
    }
}
