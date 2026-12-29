<?php
declare(strict_types=1);

/**
 * AuthController
 * Giris, kayit ve cikis islemlerini yonetir.
 */
final class AuthController extends Controller
{
    public function login(): array
    {
        if ($this->currentUser()) {
            $this->redirect('/');
        }

        $errors = [];
        $email = '';

        if ($this->isPost()) {
            $this->verifyCsrf();
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            $user = User::findFullByEmail($email);

            // Sınır IP + hesap başınadır; başkası hesabınızı kilitleyemez.
            $ip = client_ip();
            $max = max(1, (int)site_setting('login_max_attempts'));
            $window = max(1, (int)site_setting('lockout_minutes')) * 60;
            $pairKey = 'login:' . $ip . '|' . ($user ? $user['id'] : mb_strtolower($email));
            $ipKey = 'login-ip:' . $ip;

            if (!RateLimit::attempt($ipKey, $max * 4, $window) || !RateLimit::attempt($pairKey, $max, $window)) {
                $errors[] = 'Too many attempts. Please try again later.';
            } elseif ($user && password_verify($password, $user['password_hash'])) {
                RateLimit::clear($pairKey);
                RateLimit::refund($ipKey);
                session_regenerate_id(true);
                session_bind_user((int)$user['id']);

                if (!empty($_POST['remember'])) {
                    remember_me_issue((int)$user['id']);
                } else {
                    remember_me_forget();
                }
                $this->redirect('/');
            } else {
                if (!$user) {
                    password_hash($password, PASSWORD_DEFAULT); // yanıt süresi eşit kalsın
                }
                usleep(300000);
                $errors[] = 'Invalid email or password.';
            }
        }

        return [
            'errors'   => $errors,
            'email'    => $email,
        ];
    }

    public function register(): array
    {
        if ($this->currentUser()) {
            $this->redirect('/');
        }

        $errors = [];
        $username = '';
        $email = '';

        // Kayıt kapalıysa (ilk kullanıcı hariç) form gösterilmez / işlenmez
        $closed = !site_setting('registration_open') && User::countAll() > 0;
        if ($closed) {
            return ['errors' => [], 'username' => '', 'email' => '', 'closed' => true];
        }

        if ($this->isPost()) {
            $this->verifyCsrf();

            $username  = trim((string)($_POST['username'] ?? ''));
            $email     = trim((string)($_POST['email'] ?? ''));
            $password  = (string)($_POST['password'] ?? '');
            $password2 = (string)($_POST['password2'] ?? '');

            if ($err = validate_username($username)) $errors[] = $err;
            elseif (is_reserved_username($username)) $errors[] = 'This username is reserved. Please choose another one.';
            if ($err = validate_email($email))       $errors[] = $err;
            if ($err = validate_password($password)) $errors[] = $err;
            if ($password !== $password2)            $errors[] = 'The passwords do not match.';

            if (!$errors && !RateLimit::attempt('register:' . client_ip(), 10, 3600)) {
                $errors[] = 'Too many attempts. Please try again later.';
            }

            // Kullanıcı adları herkese açık; e-posta gizli kalır.
            if (!$errors && User::findPublicByUsername($username)) {
                $errors[] = 'This username is taken. Please choose another one.';
            }

            if (!$errors && User::existsByUsernameOrEmail($username, $email)) {
                $errors[] = 'We could not create an account with these details. Try a different email address.';
            }

            if (!$errors) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                try {
                    $newId = User::create($username, $email, $hash);

                    session_regenerate_id(true);
                    session_bind_user($newId);
                    $this->redirect(url());
                } catch (PDOException $ex) {
                    error_log('Register insert error: ' . $ex->getMessage());
                    $errors[] = 'We could not create an account with these details. Try a different email address.';
                }
            }
        }

        return [
            'errors'   => $errors,
            'username' => $username,
            'email'    => $email,
            'closed'   => false,
        ];
    }

    public function logout(): array
    {
        if ($this->isPost()) {
            $this->verifyCsrf();
            $this->destroySession();
            $this->redirect('/');
        }

        return [];
    }

    private function destroySession(): void
    {
        remember_me_forget();

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }
}
