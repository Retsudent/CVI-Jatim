<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Model_app;
use CodeIgniter\HTTP\ResponseInterface;

class AuthApp extends BaseController
{
    protected $db;
    protected $uuid;
    protected $model_app;
    public function __construct()
    {
        $this->db = db_connect();
        $this->model_app = new Model_app();
        $this->uuid = new \Ramsey\Uuid\UuidFactory();
    }

    public function splash()
    {
        echo view('appuser/auth/v_header_splash');
        echo view('appuser/auth/v_splash');
        echo view('appuser/auth/v_footer_splash');
    }

    public function login()
    {
        $data = [
            'title' => 'Login',
        ];

        echo view('appuser/auth/v_header_auth', $data);
        echo view('appuser/auth/v_login');
        echo view('appuser/auth/v_footer_auth');
    }

    public function loginProcess()
    {
        $username = $this->request->getPost('user_name');
        $rules = [
            'user_name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nomor telephone tidak boleh kosong',
                ]
            ],
            'user_password' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password tidak boleh kosong',
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('authapp/login')->withInput()->with('errors', $this->validator->getErrors());
        }

        $hasil = $this->cek_akun();

        switch ($hasil) {
            case 'login_sukses':
                return redirect()->to('appuser')->with('alert', '<script>Swal.fire({icon: "success", title: "Login Berhasil", showConfirmButton: false, timer: 2000});;</script>');
                break;

            case 'password_salah':
                session()->setFlashdata('alert', '<script>Swal.fire({icon: "error", title: "Login Gagal", showConfirmButton: false, timer: 2000});;</script>');
                return redirect()->to('authapp/login')->withInput()->with('error', 'Login gagal, pastikan password yang anda masukan benar');
                break;

            case 'akun_belum_aktif':
                session()->setFlashdata('alert', '<script>Swal.fire({icon: "error", title: "Login Gagal", showConfirmButton: false, timer: 2000});;</script>');
                return redirect()->to('authapp/login')->withInput()->with('error', 'Login gagal, akun tidak aktif. Silahkan hubungi admin');
                break;

            case 'akun_tidak_ditemukan':
                session()->setFlashdata('alert', '<script>Swal.fire({icon: "error", title: "Login Gagal", showConfirmButton: false, timer: 2000});;</script>');
                return redirect()->to('authapp/login')->withInput()->with('error', 'Login gagal, akun tidak ditemukan.pastikan username dan password yang anda masukan benar');
                break;
        }
    }

    private function cek_akun()
    {
        $username = $this->request->getPost('user_name');
        $password = $this->request->getPost('user_password');

        $sql = "SELECT * FROM auth_user a inner join auth_akses b on a.akses=b.id_akses WHERE username =" . $this->db->escape($username) . " LIMIT 1";
        $result = $this->db->query($sql);
        $row = $result->getRow();

        if ($result->getNumRows() === 1) {
            if ($row->aktif == 1) {
                if (password_verify($password, $row->secret)) {
                    $idx['id_user'] = $row->id_user;
                    $tgl_login = date('Y-m-d H:i:s');
                    $login = [
                        'last_login' => $tgl_login,
                    ];
                    $this->model_app->updateData('auth_user', $login, $idx);
                    $akses = $row->akses;
                    if ($akses == 1 || $akses == 2 || $akses == 3 || $akses == 4 || $akses == 5) {
                        $session_data = [
                            'id_user' => $row->id_user,
                            'username' => $row->username,
                            'nama' => $row->nama,
                            'akses' => $row->akses,
                            'nama_akses' => $row->nama_akses,
                            'email' => $row->email,
                        ];
                        $this->set_session($session_data);
                        return 'login_sukses';
                    }
                } else {
                    return 'password_salah';
                }
            } else {
                return 'akun_belum_aktif';
            }
        } else {
            return 'akun_tidak_ditemukan';
        }
    }

    private function set_session($session_data)
    {
        $sess_data = [
            'id_user' => $session_data['id_user'],
            'username' => $session_data['username'],
            'nama' => $session_data['nama'],
            'akses' => $session_data['akses'],
            'nama_akses' => $session_data['nama_akses'],
            'email' => $session_data['email'],
            'isLoggedInAppUser' => TRUE
        ];
        session()->set($sess_data);
    }

    public function register()
    {
        $data = [
            'title' => 'Register',
        ];

        echo view('appuser/auth/v_header_auth', $data);
        echo view('appuser/auth/v_register');
        echo view('appuser/auth/v_footer_auth');
    }

    public function registerProcess()
    {
        $rules = [
            'user_name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Inputan nama tidak boleh kosong',
                ]
            ],
            'user_telp' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Inputan nomor telephone tidak boleh kosong',
                ]
            ],
            'user_email' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Inputan email tidak boleh kosong',
                ]
            ],
            'user_password' => [
                'rules' => 'required|min_length[8]',
                'errors' => [
                    'required' => 'Inputan password tidak boleh kosong',
                    'min_length' => 'Inputan tidak boleh kurang dari 8 karakter'
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('authapp/register')->withInput()->with('errors',  $this->validator->getErrors());
        }

        $insert = [
            'id_user' => str_replace('-', '', $this->uuid->uuid4()),
            'nama' => $this->request->getPost('user_name'),
            'telp' => $this->request->getPost('user_telp'),
            'email' => $this->request->getPost('user_email'),
            'username' => $this->request->getPost('user_telp'),
            'secret' => password_hash($this->request->getPost('user_password'), PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s'),
            'aktif' => 0,
            'akses' => 5,
        ];

        $this->model_app->insertData('auth_user', $insert);

        return redirect()->to('authapp/verification/' . $insert['id_user'])->with('success', 'Kode otp akan di kirimkan melalui whatsapp anda.');
    }

    public function verification()
    {
        $id_user = $this->request->getUri()->getSegment(3);
        $row_user = $this->model_app->getSelectedData('auth_user', ['id_user' => $id_user])->getRow();
        $otp = $this->generate_token();
        session()->set('otp', $otp);
        $this->sendOtpCode($row_user, $otp);

        $data = [
            'title' => 'Verifikasi',
            'id_user' => $id_user,
        ];

        echo view('appuser/auth/v_header_auth', $data);
        echo view('appuser/auth/v_verifikasi');
        echo view('appuser/auth/v_footer_auth');
    }

    public function verificationProcess()
    {
        $id_user = $this->request->getPost('id_user');

        $rules = [
            'user_code' => [
                'rules' => 'required|max_length[6]',
                'errors' => [
                    'required' => 'Inputan tidak boleh kosong',
                    'max_length' => 'Inputan tidak boleh lebih dari 6 karakter',
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('authapp/verification/' . $id_user)->with('errors', $this->validator->getErrors());
        }

        // if (session()->get('otp') !== $this->request->getPost('user_code')) {
        //     return redirect()->to('authapp/verification/' . $id_user)->with('error', 'Kode otp tidak sama!');
        // }

        $update = [
            'aktif' => 1,
        ];

        $this->model_app->updateData('auth_user', $update, ['id_user' => $id_user]);

        return redirect()->to('authapp/login')->with('success', 'Akun telah berhasil di aktifkan, silahkan login dengan akun anda.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/authapp/login');
    }

    private function sendOtpCode($row_user, $otp)
    {
        $secwablas = getenv('SECRET_KEY_WABLAS');
        $setting = $this->model_app->getServerWa();
        foreach ($setting as $row) {
            $sender = $row->no_wa;
            $api = $row->api_wa;
            $server = $row->server_wa;
        }

        $telp = $row_user->telp;

        if (($telp != '') && ($telp != '-') && ($telp != '0')) {
            //API V1
            $message = '_*CVI JATIM*_' . PHP_EOL . PHP_EOL . 'Berikut adalah kode OTP untuk mengaktifkan akun anda ' . PHP_EOL . PHP_EOL . 'Kode OTP : *' . $otp . '*' . PHP_EOL . PHP_EOL . '_Harap jangan sampai disebar kode aktivasi ini, terima kasih._';

            $curl = curl_init();
            $token = $api;
            $data = [
                'phone' => $telp,
                'message' => $message,
            ];
            curl_setopt(
                $curl,
                CURLOPT_HTTPHEADER,
                [
                    "Authorization: $token.$secwablas",
                ]
            );
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($curl, CURLOPT_URL, $server . "/api/send-message");
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            $getResult = curl_exec($curl);
            curl_close($curl);

            $array = json_decode($getResult, true);
            foreach ($array['data']['messages'] as $row) {
                $idmessagge = $row["id"];
                $statusmessagge = $row["status"];
            }
            $deviceid = $array['data']['device_id'];

            $whatsapp = [
                'sender' => $sender,
                'phone' => $telp,
                'message' => $message,
                'id_message' => $idmessagge,
                'device_id' => $deviceid,
                'status' => $statusmessagge,
                'date_create' => date('Y-m-d H:i:s'),
                'date_send' => date('Y-m-d H:i:s'),
            ];
            $this->model_app->insertData('tbl_wagateway', $whatsapp);
        }
    }

    private function generate_token()
    {
        $length = 6;
        $characters = '1234567890';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}
