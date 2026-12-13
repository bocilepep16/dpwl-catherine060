<?php
class Controller
{
    public function __construct()
    {
        $this->session = new session();
        $session = $this->session;
        $this->load = new class($session) {
            private $session;
            public function __construct($session)
            {
                $this->session = $session;
            }

            public function view($viewName, $data = [])
            {
                $data['EmPlg'] = $this->session->userdata('EmailPlg');
                $data['NmPlg'] = $this->session->userdata('NmPlg');

                extract($data);

                include './view/' . $viewName . '.php';
            }

            public function model($modelName)
            {
                require_once './model/' . $modelName . '.php';
                $modelName = basename($modelName);
                return new $modelName();
            }

            public function post($key = null)
            {
                if ($key === null) {
                    return $_POST;
                }

                return $_POST[$key] ?? null;
            }

            public function get($key = null)
            {
                if ($key === null) {
                    return $_GET;
                }

                return $_GET[$key] ?? null;
            }
        };
    }
}
