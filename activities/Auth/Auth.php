<?php

namespace Activities\Auth;

use Database\Database;


class Auth
{

    public function loginRegister()
    {
        require_once BASE_PATH . '/template/auth/login-register.php';
    }


    private function generateOtp()
    {
        return rand(1000, 9999);
    }

    private function storeOtp($otpCode, $user_id, $type)
    {
        $db = new Database();
        $expire_at = date('Y-m-d H:i:s', strtotime('+5 minutes'));
        $db->insert('user_otps', ['otp', 'user_id', 'expire_at', 'type'], [$otpCode, $user_id, $expire_at, $type]);
        return true;
    }

    public function loginRegisterStore($request)
    {
        $db = new Database();

        
        if(empty($request['mobile']) || !preg_match('/^09\d{9}$/', $request['mobile']) )
        {
            flash('login-error', 'فیلد موبایل اجباری است و فرمت باید صحیح وارد شود..');
            $this->redirectBack();
        }
        else
        {
            $user = $db->select("SELECT * FROM `users` WHERE mobile = ?", [$request['mobile']])->fetch();
            if($user == null)
            //register
            {
                $db->insert('users', ['mobile', 'type'], [$request['mobile'] ]);
                $newUser = $db->select("SELECT * FROM `users` WHERE mobile = ?", [$request['mobile']])->fetch();
                $otp = $this->generateOtp();
                $this->storeOtp($otp, $newUser->id, '0');
                $this->redirect('otp-verify?mobile=' . $request['mobile']);
            }
            else
            //login 
            {
                $otp = $this->generateOtp();
                $this->storeOtp($otp, $user->id, '1');
                $this->redirect('otp-verify?mobile=' . $request['mobile']);
            }
        }
    }


    public function otpVerifyView()
    {
        require_once BASE_PATH . '/template/auth/otp-verify.php';
    }

    public function otpVerify($otp, $mobile)
    {
        $db= new Database();
        $otpRecord = $db->select("SELECT * FROM user_otps WHERE otp = ? AND expire_at > now()", [$otp])->fetch();

        if($otpRecord == null)
        {
            return false;

        }
        else
        {
            $db->delete('user_otps', $otpRecord->id);
            $user = $db->select("SELECT * FROM users WHERE mobile = ? ", [$mobile])->fetch();
            if($user && $user->is_active == 0)
            {
                $db->update('users', $user->id, ['is_active'], ['1']);
            }
            return true;
        }

    }

    public function otpVerifyStore($request)
    {
        if($this->otpVerify($request['otp'], $request['mobile']))
        {
            $db = new Database();
            $user = $user = $db->select("SELECT * FROM users WHERE mobile = ? ", [$request['mobile']])->fetch();
            $_SESSION['user'] = $user->id;
            $this->redirect('/');
        }
        else
        {

            flash('otp-error', 'کد وارد شده صحیح نمیباشد.');
            $this->redirectBack();
        }
    }



    public function logout()
    {
        if (isset($_SESSION['user'])) {
            unset($_SESSION['user']);
            session_destroy();
        }
        $this->redirect('login');
    }


    public function checkAdmin()
    {
        if (isset($_SESSION['user'])) {
            $db = new Database();
            $user = $db->select("SELECT * FROM users WHERE id = ?", [$_SESSION['user']])->fetch();
            if ($user != null) {
                if ($user['permission'] != 'admin') {
                    $this->redirect('home');
                }
            } else {
                $this->redirect('home');
            }
        } else {
            $this->redirect('home');
        }
    }


    protected function redirect($url)
    {
        header("Location: " . trim(CURRENT_DOMAIN, '/ ') . '/' . trim($url, '/ '));
        exit;
    }

    protected function redirectBack()
    {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
